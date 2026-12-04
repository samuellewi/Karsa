<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ForumController extends Controller
{
    // Display all accessible forums
    
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tab' => ['nullable', Rule::in([
                'discover', 'joined', 'mine'
            ])],

            'search' => ['nullable', 'string', 'max:100'],

            'category' => ['nullable', Rule::in([
                'all', 'academic', 'technology',
                'business', 'design', 'others'
            ])],

            'sort' => ['nullable', Rule::in([
                'active', 'members', 'recent'
            ])],
        ]);

    $userId = $request->user()?->id;

    $tab = $validated['tab'] ?? 'discover';
    $search = trim($validated['search'] ?? '');
    $category = $validated['category'] ?? 'all';
    $sort = $validated['sort'] ?? 'active';

    // Authentication for personal tabs
    if ($userId === null && $tab !== 'discover') {
        return redirect()->route('login');
    }

    // Base query and visibility protection
    $query = Forum::query()
        ->where(function ($query) use ($userId) {

            $query->where('visibility', 'public');

            if ($userId !== null) {
                $query->orWhereHas(
                    'memberships',
                    function ($membership) use ($userId) {
                        $membership->where('user_id', $userId);
                    }
                );
            }
        })
        ->with('creator')
        ->withCount(['members', 'posts'])
        ->withExists([
            'memberships as is_joined' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            },
        ]);

    // Joined forums
    if ($tab === 'joined') {
        $query->whereHas(
            'memberships',
            function ($membership) use ($userId) {
                $membership->where('user_id', $userId);
            }
        );
    }

    // Forums created by the current user
    if ($tab === 'mine') {
        $query->where('user_id', $userId);
    }

    // Search by forum name or description
    if ($search !== '') {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'ilike', '%' . $search . '%')
                ->orWhere('description', 'ilike', '%' . $search . '%');
        });
    }

    // Category filtering
    if ($category !== 'all') {
        $query->where('category', $category);
    }

    // Sorting
    switch ($sort) {

        case 'members':
            $query->orderByDesc('members_count');
            break;

        case 'recent':
            $query->orderByDesc('created_at');
            break;

        default:
            $query->orderByDesc('posts_count');
            break;
    }

    // Pagination
        $forums = $query
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('page.forum', compact(
            'forums',
            'tab',
            'search',
            'category',
            'sort'
        ));
    }


    // Display create forum form
    public function create()
    {
        return view('page.create-forum');
    }

    // Store a new forum
    public function store(Request $request)
    {
        $validated = $request->validate([
            'forum_name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],

            'category' => [
                'required',
                Rule::in([
                    'academic',
                    'technology',
                    'business',
                    'design',
                    'others',
                ]),
            ],

            'forum_icon' => [
                'required',
                Rule::in([
                    'code',
                    'palette',
                    'school',
                    'business',
                    'science',
                    'groups',
                    'analytics',
                    'camera_alt',
                ]),
            ],

            'visibility' => [
                'required',
                Rule::in(['public', 'private']),
            ],
        ]);

        DB::transaction(function () use ($validated, $request) {

            // Create forum
            $forum = Forum::create([
                'user_id' => $request->user()->id,
                'name' => $validated['forum_name'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'icon' => $validated['forum_icon'],
                'visibility' => $validated['visibility'],
            ]);

            // Register forum creator as owner
            $forum->members()->attach(
                $request->user()->id,
                ['role' => 'owner']
            );
        });

        return redirect()
            ->route('forum.index')
            ->with('success', 'Forum created successfully!');
    }

    // Join a public forum
    public function join(Request $request, Forum $forum)
    {
        $userId = $request->user()->id;

        abort_unless($forum->visibility === 'public', 403);

        if ($forum->user_id == $userId) {
            return back()->with('error', 'You are the owner of this forum.');
        }

        $forum->memberships()->firstOrCreate(
            ['user_id' => $userId],
            ['role' => 'member']
        );

        return back()->with('success', 'Successfully joined the forum!');
    }

    // Leave a forum
    public function leave(Request $request, Forum $forum)
    {
        $userId = $request->user()->id;

        if ($forum->user_id == $userId) {
            return back()->with('error', 'The owner cannot leave the forum.');
        }

        $forum->memberships()
            ->where('user_id', $userId)
            ->where('role', '!=', 'owner')
            ->delete();

        return back()->with('success', 'Successfully left the forum!');
    }
}
