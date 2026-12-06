import argparse
import json
import sys
from pathlib import Path
import joblib

from preprocess import preprocess_text

BASE_DIR = Path(__file__).resolve().parent
MODELS_DIR = BASE_DIR / "models"


def load_artifacts():
    vectorizer_path = MODELS_DIR / "tfidf_vectorizer.pkl"
    model_path = MODELS_DIR / "rf_model.pkl"
    meta_path = MODELS_DIR / "model_metadata.json"

    if not vectorizer_path.exists() or not model_path.exists():
        raise FileNotFoundError(
            "Model belum dilatih. Jalankan terlebih dahulu: python ml/train.py"
        )

    vectorizer = joblib.load(vectorizer_path)
    model = joblib.load(model_path)
    metadata = {}
    if meta_path.exists():
        with open(meta_path, "r", encoding="utf-8") as f:
            metadata = json.load(f)

    return vectorizer, model, metadata


def predict_category(text: str) -> dict:
    cleaned_text = preprocess_text(text)
    if not cleaned_text:
        return {
            "success": False,
            "message": "Teks keluhan terlalu singkat atau tidak mengandung kata kunci yang dikenali.",
        }

    vectorizer, model, metadata = load_artifacts()
    X_tfidf = vectorizer.transform([cleaned_text])

    # Cek jika tidak ada satu pun kata pada input yang cocok dengan vocabulary model
    if X_tfidf.nnz == 0:
        return {
            "success": False,
            "message": "Kata kunci belum dikenali oleh model. Silakan pilih kategori secara manual atau lengkapi deskripsi.",
            "cleaned_text": cleaned_text,
        }

    proba = model.predict_proba(X_tfidf)[0]
    classes = list(model.classes_)
    best_idx = int(proba.argmax())
    predicted_code = str(classes[best_idx])
    confidence = round(float(proba[best_idx]), 4)

    category_names = metadata.get("categories", {})
    predicted_name = category_names.get(predicted_code, predicted_code)

    probabilities = {
        str(cls): round(float(score), 4)
        for cls, score in sorted(zip(classes, proba), key=lambda item: item[1], reverse=True)
    }

    return {
        "success": True,
        "predicted_code": predicted_code,
        "predicted_name": predicted_name,
        "confidence": confidence,
        "cleaned_text": cleaned_text,
        "probabilities": probabilities,
    }


def read_input_text() -> str:
    parser = argparse.ArgumentParser(description="Prediksi kategori tiket dengan TF-IDF + Random Forest")
    parser.add_argument("--text", type=str, default=None, help="Teks keluhan tiket")
    args = parser.parse_args()

    if args.text is not None:
        return args.text

    raw_stdin = sys.stdin.read().strip()
    if not raw_stdin:
        return ""

    try:
        payload = json.loads(raw_stdin)
        if isinstance(payload, dict) and "text" in payload:
            return str(payload["text"])
    except json.JSONDecodeError:
        pass

    return raw_stdin


if __name__ == "__main__":
    try:
        # Pastikan output stdout memakai UTF-8 di Windows
        if hasattr(sys.stdout, "reconfigure"):
            sys.stdout.reconfigure(encoding="utf-8")

        input_text = read_input_text()
        result = predict_category(input_text)
        print(json.dumps(result, ensure_ascii=False))
    except Exception as exc:
        error_payload = {
            "success": False,
            "message": str(exc),
        }
        print(json.dumps(error_payload, ensure_ascii=False))
        sys.exit(1)
