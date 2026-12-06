import re
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory

# Inisialisasi Sastrawi sekali saja agar cepat saat batch processing
_stemmer = StemmerFactory().create_stemmer()
_stopword_factory = StopWordRemoverFactory()
_stopwords = set(_stopword_factory.get_stop_words())

# Pertahankan kata negasi penting agar makna keluhan tidak hilang (misal: "tidak bisa", "gagal")
_stopwords.difference_update({"tidak", "belum", "bukan", "jangan", "tanpa"})

# Normalisasi istilah teknis IT Bahasa Indonesia agar tidak terpecah saat cleansing
_NORMALIZATION_RULES = [
    (r"\bwi[\s\-]?fi\b", "wifi"),
    (r"\be[\s\-]?mail\b", "email"),
    (r"\be[\s\-]?faktur\b", "efaktur"),
    (r"\bon[\s\-]?site\b", "onsite"),
    (r"\bblue\s*screen\b", "bluescreen"),
    (r"\btimed?\s*out\b", "timeout"),
    (r"\bpaper\s*jam\b", "paperjam"),
    (r"\bmneyala\b", "menyala"),
    (r"\bnyalain\b", "nyala"),
]


def normalize_terms(text: str) -> str:
    """Menyeragamkan penulisan istilah teknis IT dan typo umum sebelum cleansing."""
    for pattern, replacement in _NORMALIZATION_RULES:
        text = re.sub(pattern, replacement, text)
    return text


def case_folding(text: str) -> str:
    """1. Case Folding: ubah seluruh huruf menjadi huruf kecil."""
    return str(text).lower().strip()


def cleansing(text: str) -> str:
    """2. Cleansing: normalisasi istilah, hapus URL, angka berdiri sendiri, tanda baca, dan spasi ganda."""
    text = re.sub(r"http\S+|www\.\S+", " ", text)
    text = normalize_terms(text)
    text = re.sub(r"[^a-z0-9\s]", " ", text)
    text = re.sub(r"\b\d+\b", " ", text)
    text = re.sub(r"\s+", " ", text).strip()
    return text


def tokenizing(text: str) -> list[str]:
    """3. Tokenizing: memecah kalimat menjadi daftar kata (token)."""
    if not text:
        return []
    return text.split()


def stopword_removal(tokens: list[str]) -> list[str]:
    """4. Stopword Removal: membuang kata tugas umum yang tidak bermakna spesifik."""
    return [word for word in tokens if word not in _stopwords and len(word) > 1]


def stemming(tokens: list[str]) -> list[str]:
    """5. Stemming: mengubah kata berimbuhan menjadi kata dasar (Sastrawi)."""
    return [_stemmer.stem(word) for word in tokens]


def preprocess_text(text: str, return_steps: bool = False):
    """
    Pipeline lengkap Text Preprocessing Bahasa Indonesia.
    Digunakan bersama oleh train.py dan predict.py agar hasil konsisten.
    """
    step_case = case_folding(text)
    step_clean = cleansing(step_case)
    step_tokens = tokenizing(step_clean)
    step_stopword = stopword_removal(step_tokens)
    step_stem = stemming(step_stopword)
    final_text = " ".join(step_stem)

    if return_steps:
        return {
            "raw": text,
            "case_folding": step_case,
            "cleansing": step_clean,
            "tokenizing": step_tokens,
            "stopword_removal": step_stopword,
            "stemming": step_stem,
            "final": final_text,
        }

    return final_text
