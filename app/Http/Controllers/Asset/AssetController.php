<?php

namespace App\Http\Controllers\Asset;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\AssetRequest;
use App\Http\Resources\Asset\AssetAssignmentResource;
use App\Http\Resources\Asset\AssetCategoryResource;
use App\Http\Resources\Asset\AssetMaintenanceResource;
use App\Http\Resources\Asset\AssetResource;
use App\Http\Resources\Asset\LocationResource;
use App\Models\Asset\Asset;
use App\Models\Asset\AssetAssignment;
use App\Models\Asset\AssetCategory;
use App\Models\Asset\AssetMaintenanceLog;
use App\Models\Asset\Location;
use App\Models\Employee;
use App\Models\Ticket\Ticket;
use App\Services\Asset\AssetAttachmentService;
use App\Supports\Pages\Asset\AssetPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Response;
use Throwable;

class AssetController extends Controller
{
    public function index(): Response
    {
        $tab = request()->query('tab', 'asset');
        $currentPage = (int) (request()->query('page', 1));
        $currentLoad = (int) (request()->query('load', 10));
        $currentField = request()->query('field', 'created_at');
        $currentDirection = request()->query('direction', 'desc');
        $currentSearch = request()->query('search');

        // 1. Assets Query
        $assets = Asset::query()
            ->with([
                'category:id,code,name',
                'location:id,location_name',
            ])
            ->when($tab === 'asset' && $currentSearch, fn($q) => $q->filter(['search' => $currentSearch]))
            ->when($tab === 'asset', fn($q) => $q->sorting(['field' => $currentField, 'direction' => $currentDirection]))
            ->paginate($tab === 'asset' ? $currentLoad : 10, ['*'], 'page', $tab === 'asset' ? $currentPage : 1)
            ->withQueryString();

        // 2. Categories Query (withCount assets)
        $categories = AssetCategory::query()
            ->withCount('assets')
            ->when($tab === 'category' && $currentSearch, fn($q) => $q->filter(['search' => $currentSearch]))
            ->when($tab === 'category', fn($q) => $q->sorting(['field' => $currentField, 'direction' => $currentDirection]))
            ->paginate($tab === 'category' ? $currentLoad : 10, ['*'], 'page', $tab === 'category' ? $currentPage : 1)
            ->withQueryString();

        // 3. Locations Query (withCount assets)
        $locations = Location::query()
            ->withCount('assets')
            ->when($tab === 'location' && $currentSearch, fn($q) => $q->filter(['search' => $currentSearch]))
            ->when($tab === 'location', fn($q) => $q->sorting(['field' => $currentField, 'direction' => $currentDirection]))
            ->paginate($tab === 'location' ? $currentLoad : 10, ['*'], 'page', $tab === 'location' ? $currentPage : 1)
            ->withQueryString();

        return inertia('Asset/Index', [
            'pageSettings' => fn() => AssetPage::index(),

            'assets' => fn() => AssetResource::collection($assets)
                ->additional([
                    'meta' => [
                        'has_pages' => $assets->hasPages(),
                    ],
                ]),

            'categories' => fn() => AssetCategoryResource::collection($categories)
                ->additional([
                    'meta' => [
                        'has_pages' => $categories->hasPages(),
                    ],
                ]),

            'locations' => fn() => LocationResource::collection($locations)
                ->additional([
                    'meta' => [
                        'has_pages' => $locations->hasPages(),
                    ],
                ]),

            'state' => fn() => [
                'tab' => $tab,
                'page' => $currentPage,
                'search' => $currentSearch ?? '',
                'load' => $currentLoad,
                'field' => $currentField,
                'direction' => $currentDirection,
            ],

            'items' => fn() => AssetPage::breadcrumbs(),
        ]);
    }

    public function show(string $id): Response
    {
        $asset = Asset::query()
            ->with([
                'category:id,code,name',
                'location:id,location_name',
                'currentAssignment.employee',
                'assignments.employee',
                'assignments.assignedBy',
                'attachments.uploader',
                'ticketAssets.ticket.creator',
            ])
            ->findOrFail($id);

        $categories = AssetCategory::query()->select(['id', 'code', 'name'])->get();
        $locations = Location::query()->select(['id', 'location_name'])->get();

        return inertia('Asset/Detail', [
            'pageSettings' => fn() => AssetPage::show($asset),
            'items' => fn() => AssetPage::showBreadcrumbs(),
            'asset' => fn() => new AssetResource($asset),
            'categories' => fn() => AssetCategoryResource::collection($categories),
            'locations' => fn() => LocationResource::collection($locations),
        ]);
    }

    public function store(AssetRequest $request, AssetAttachmentService $attachmentService): RedirectResponse
    {
        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $attachmentService, &$uploadedFiles) {
                $user = Auth::user();

                $asset = Asset::create([
                    'asset_code' => $request->asset_code,
                    'name' => $request->name,
                    'asset_category_id' => $request->asset_category_id,
                    'brand' => $request->brand,
                    'model' => $request->model,
                    'serial_number' => $request->serial_number,
                    'processor' => $request->processor,
                    'ram' => $request->ram,
                    'storage' => $request->storage,
                    'os' => $request->os,
                    'ip_address' => $request->ip_address,
                    'mac_address' => $request->mac_address,
                    'location_id' => $request->location_id,
                    'purchase_date' => $request->purchase_date,
                    'purchase_price' => $request->purchase_price,
                    'warranty_expiry' => $request->warranty_expiry,
                    'end_of_life' => $request->end_of_life,
                    'condition' => $request->condition,
                    'status' => $request->status,
                    'notes' => $request->notes,
                ]);

                if ($request->hasFile('attachments')) {
                    $uploadedFiles = $attachmentService->store(
                        $asset,
                        $request->file('attachments'),
                        $user
                    );
                }
            });

            flashMessage(MessageType::CREATED->message('Aset'));
            return to_route('assets.index', ['tab' => 'asset']);
        } catch (Throwable $e) {
            $attachmentService->deleteFiles($uploadedFiles);
            report($e);

            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');
            return back()->withInput();
        }
    }

    public function update(AssetRequest $request, string $id): RedirectResponse
    {
        try {
            $asset = Asset::query()->findOrFail($id);

            $asset->update([
                'asset_code' => $request->asset_code,
                'name' => $request->name,
                'asset_category_id' => $request->asset_category_id,
                'brand' => $request->brand,
                'model' => $request->model,
                'serial_number' => $request->serial_number,
                'processor' => $request->processor,
                'ram' => $request->ram,
                'storage' => $request->storage,
                'os' => $request->os,
                'ip_address' => $request->ip_address,
                'mac_address' => $request->mac_address,
                'location_id' => $request->location_id,
                'purchase_date' => $request->purchase_date,
                'purchase_price' => $request->purchase_price,
                'warranty_expiry' => $request->warranty_expiry,
                'end_of_life' => $request->end_of_life,
                'condition' => $request->condition,
                'status' => $request->status,
                'notes' => $request->notes,
            ]);

            flashMessage(MessageType::UPDATED->message('Aset'));

            return to_route('assets.index');
        } catch (Throwable $e) {
            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return to_route('assets.index');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        try {
            $asset = Asset::query()->findOrFail($id);

            $asset->delete();

            flashMessage(MessageType::DELETE->message('Aset'));

            return to_route('assets.index');
        } catch (Throwable $e) {
            flashMessage(
                MessageType::ERROR->message(error: $e->getMessage()),
                'error'
            );

            return to_route('assets.index');
        }
    }
}
