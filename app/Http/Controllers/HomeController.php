<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    // builds data shown on home page.
    public function index()
    {
        // gets user count from db with eloquent.
        $userCount = Cache::remember('dashboard.user_count', now()->addMinutes(5), function (): int {
            return User::count();
        });

        // stores plain arrays in cache so db cache doesnt rebuild php objects.
        $newestUsers = Cache::remember('dashboard.newest_users.v2', now()->addMinutes(5), function (): array {
            return User::query()
                ->latest()
                ->take(5)
                ->get()
                ->map(function (User $user): array {
                    return [
                        'name' => $user->name,
                        'email' => $user->email,
                        'joined_on' => $user->created_at->format('M j, Y'),
                        'joined_ago' => $user->created_at->diffForHumans(),
                    ];
                })
                ->all();
        });

        // collection helps shape data after fetching.
        $emailDomains = collect($newestUsers)
            ->pluck('email')
            ->map(fn (string $email): string => strtolower(substr(strrchr($email, '@') ?: '', 1)))
            ->filter()
            ->unique()
            ->values();

        // gets some posts from public api.
        $learningFeed = Cache::remember('dashboard.learning_feed.v2', now()->addMinutes(10), function (): array {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->get('https://jsonplaceholder.typicode.com/posts', [
                    '_limit' => 3,
                ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json())
                ->map(function (array $post): array {
                    return [
                        'title' => str($post['title'] ?? 'Untitled post')->headline()->toString(),
                        'body' => str($post['body'] ?? '')
                            ->replaceMatches('/\s+/', ' ')
                            ->limit(110)
                            ->toString(),
                    ];
                })
                ->all();
        });

        return view('home', [
            'userCount' => $userCount,
            'newestUsers' => $newestUsers,
            'emailDomains' => $emailDomains,
            'learningFeed' => $learningFeed,
        ]);
    }
}
