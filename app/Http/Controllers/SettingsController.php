<?php

namespace App\Http\Controllers;

use App\Repositories\YandexOrganizationRepository;
use App\Repositories\YandexReviewRepository;
use App\Services\Collectors\YandexMapsReviewsCollector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SettingsController extends Controller
{
    private YandexOrganizationRepository $orgRepo;
    private YandexReviewRepository $reviewRepo;
    private YandexMapsReviewsCollector $collector;

    public function __construct(
        YandexOrganizationRepository $orgRepo,
        YandexReviewRepository $reviewRepo,
        YandexMapsReviewsCollector $collector
    ) {
        $this->orgRepo = $orgRepo;
        $this->reviewRepo = $reviewRepo;
        $this->collector = $collector;
    }

    public function index()
    {
        $user = Auth::user();
        $organization = $user->yandex_organization;

        return Inertia::render('settings/index', [
            'organization' => $organization
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'link' => 'required|url|regex:/yandex\.ru\/maps\/org\//',
        ]);

        $user = Auth::user();

        $organization = $this->orgRepo->updateOrCreateForUser($user->id, [
            'link' => $request->link,
            'lastUploadedAt' => now()->toDateString(),
        ]);

        try {
            $reviews = $this->collector->collect($request->link);

            $reviewsArray = $reviews->map(function ($review) {
                return [
                    'external_id'   => $review['review_id'] ?? null,
                    'person_name'   => $review['author'] ?? '',
                    'person_phone'  => null,
                    'date'          => $review['date'] ? date('Y-m-d', strtotime($review['date'])) : null,
                    'estimation'    => $review['rating'] ?? 0,
                    'text'          => $review['text'] ?? '',
                ];
            })->filter(fn($item) => !empty($item['external_id']))->values()->toArray();

            $this->reviewRepo->save($organization->id, $reviewsArray);

            return back()->with('success', 'Отзывы успешно загружены');
        } catch (\Exception $e) {
            \Log::error('Error collecting reviews: ' . $e->getMessage());
            return back()->with('error', 'Ошибка при загрузке отзывов: ' . $e->getMessage());
        }
    }
}
