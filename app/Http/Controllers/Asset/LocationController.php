<?php

namespace App\Http\Controllers\Asset;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\LocationRequest;
use App\Http\Resources\Asset\LocationResource;
use App\Models\Asset\Location;
use App\Supports\Pages\Asset\LocationPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Throwable;

class LocationController extends Controller
{
    public function index(): RedirectResponse
    {
        return to_route('assets.index', ['tab' => 'location']);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request) {
                Location::create([
                    'code' => $request->code,
                    'location_name' => $request->location_name,
                    'building' => $request->building,
                    'floor' => $request->floor,
                    'room' => $request->room,
                    'description' => $request->description,
                ]);
            });

            flashMessage(MessageType::CREATED->message('Lokasi'));

            return to_route('assets.index', ['tab' => 'location']);
        } catch (Throwable $e) {
            report($e);

            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return back()->withInput();
        }
    }

    public function update(LocationRequest $request, string $id): RedirectResponse
    {
        try {
            $location = Location::query()->findOrFail($id);

            $location->update([
                'code' => $request->code,
                'location_name' => $request->location_name,
                'building' => $request->building,
                'floor' => $request->floor,
                'room' => $request->room,
                'description' => $request->description,
            ]);

            flashMessage(MessageType::UPDATED->message('Lokasi'));

            return to_route('assets.index', ['tab' => 'location']);
        } catch (Throwable $e) {
            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return to_route('assets.index', ['tab' => 'location']);
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $location = Location::query()->findOrFail($id);

            if ($location->assets()->exists()) {
                flashMessage(
                    MessageType::ERROR->message(
                        error: 'Lokasi masih digunakan oleh aset.'
                    ),
                    'error'
                );

                return to_route('assets.index', ['tab' => 'location']);
            }

            $location->delete();

            flashMessage(MessageType::DELETE->message('Lokasi'));

            return to_route('assets.index', ['tab' => 'location']);
        } catch (Throwable $e) {
            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return to_route('assets.index', ['tab' => 'location']);
        }
    }
}
