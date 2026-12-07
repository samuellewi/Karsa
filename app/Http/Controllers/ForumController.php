<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ForumController extends Controller
{
    // Display all accessible forums

    public function index(Request $request)
    {
        $validated = $request->validate([
            'tab' => ['nullable', Rule::in(['discover', 'joined', 'mine', 'invitations'])],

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

        $receivedInvitations = collect();
        $pendingInvitationCount = 0;

        if ($request->user()) {
            $invitationQuery = $request->user()
                ->receivedForumInvitations()
                ->where('status', 'pending');

            $pendingInvitationCount = (clone $invitationQuery)->count();

            if ($tab === 'invitations') {
                $receivedInvitations = $invitationQuery
                    ->with(['forum', 'inviter:id,name'])
                    ->latest('updated_at')
                    ->orderByDesc('id')
                    ->paginate(10, ['*'], 'invitations_page')
                    ->withQueryString();
            }
        }

        return view('page.forum', compact(
            'forums',
            'tab',
            'search',
            'category',
            'sort',
            'receivedInvitations',
            'pendingInvitationCount'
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

        if ($forum->visibility === 'private') {
            return redirect()
                ->route('forum.index', ['tab' => 'joined'])
                ->with('success', 'You have successfully left the forum.');
        }

        return back()->with('success', 'You have successfully left the forum.');

    }

    // Display forum detail
    public function show(Request $request, Forum $forum, SupabaseStorageService $storage)
    {
        $userId = $request->user()?->id;

        $isOwner = $userId !== null
            && $forum->user_id == $userId;

        $membershipRole = $userId !== null
        ? $forum->memberships()
            ->where('user_id', $userId)
            ->value('role')
        : null;

    $isJoined = $membershipRole !== null;
    $isModerator = $membershipRole === 'moderator';

        // Protect private forums
        abort_unless(
            $forum->visibility === 'public'
            || $isOwner
            || $isJoined,
            403
        );

        // Validate active tab and member filters
        $validated = $request->validate([
            'tab' => [
                'nullable',
                Rule::in(['posts', 'members', 'about']),
            ],
            'member_search' => ['nullable', 'string', 'max:100'],
            'member_role' => [
                'nullable',
                Rule::in(['all', 'owner', 'moderator', 'member']),
            ],
        ]);

        $tab = $validated['tab'] ?? 'posts';
        $memberSearch = trim($validated['member_search'] ?? '');
        $memberRole = $validated['member_role'] ?? 'all';

        // Load forum information
        $forum->load('creator');
        $forum->loadCount(['members', 'posts']);

        $posts = null;
        $members = null;
        $pendingInvitations = collect();

        // Load posts only when Posts tab is active
        if ($tab === 'posts') {
            $postQuery = $forum->posts()
                ->with([
                    'user:id,name,major,avatar',
                    'tags',
                    'images',
                ])
                ->withCount('comments')
                ->withSum('votes as vote_score', 'vote');

            // Retrieve interaction status for authenticated users
            if ($userId !== null) {
                $postQuery->withSum([
                    'votes as user_vote' => function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    },
                ], 'vote');
                $postQuery->withExists([
                    'bookmarks as is_bookmarked' => function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    },
                ]);
            }

            $posts = $postQuery
                ->latest('created_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString();

            // Generate signed URLs for public forum images
            if ($forum->visibility === 'public') {
                $imagePaths = $posts->getCollection()
                    ->flatMap(function ($post) {
                        return $post->images->pluck('image_path');
                    })
                    ->unique()
                    ->values()
                    ->all();

                $signedUrls = $storage->createSignedUrls($imagePaths, 300);

                foreach ($posts as $post) {
                    foreach ($post->images as $image) {
                        $image->setAttribute(
                            'signed_url',
                            $signedUrls[$image->image_path] ?? null
                        );
                    }
                }
            }
        }

        // Load members only when Members tab is active
        if ($tab === 'members') {

            if ($isOwner || $isModerator) {
                $pendingInvitations = $forum->invitations()
                    ->where('status', 'pending')
                    ->with([
                        'recipient:id,name,major',
                        'inviter:id,name',
                    ])
                    ->latest('updated_at')
                    ->orderByDesc('id')
                    ->paginate(10, ['*'], 'invitations_page')
                    ->withQueryString();
            }

            $memberQuery = $forum->members();

            // Search by name or major
            if ($memberSearch !== '') {
                $memberQuery->where(function ($query) use ($memberSearch) {
                    $query->where('users.name', 'ilike', '%' . $memberSearch . '%')
                        ->orWhere('users.major', 'ilike', '%' . $memberSearch . '%');
                });
            }

            // Filter by role
            if ($memberRole !== 'all') {
                $memberQuery->wherePivot('role', $memberRole);
            }

            // Sort and paginate
            $members = $memberQuery
                ->orderByRaw("
                    CASE forum_members.role
                        WHEN 'owner' THEN 0
                        WHEN 'moderator' THEN 1
                        ELSE 2
                    END
                ")
                ->orderBy('users.name')
                ->orderBy('users.id')
                ->paginate(15)
                ->withQueryString();
        }

        return view('page.forum-detail', compact(
            'forum',
            'posts',
            'members',
            'tab',
            'isOwner',
            'isJoined',
            'isModerator',
            'memberSearch',
            'memberRole',
            'pendingInvitations'
        ));
    }

    // Display edit forum form
    public function edit(Request $request, Forum $forum)
    {
        // Only the owner can edit the forum
        abort_unless(
            $request->user()->id == $forum->user_id,
            403
        );

        return view('page.edit-forum', compact('forum'));
    }

// Update forum information
    public function update(Request $request, Forum $forum)
    {
        // Only the owner can update the forum
        abort_unless(
            $request->user()->id == $forum->user_id,
            403
        );

        // Validate input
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

        // Update forum
        $forum->update([
            'name' => $validated['forum_name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'icon' => $validated['forum_icon'],
            'visibility' => $validated['visibility'],
        ]);

        return redirect()
            ->route('forum.show', $forum)
            ->with('success', 'Forum successfully updated!');
    }

    // Delete forum and all related data
    public function destroy(Request $request, Forum $forum)
    {
        // Only the owner can delete the forum
        abort_unless(
            $request->user()->id == $forum->user_id,
            403
        );

        DB::transaction(function () use ($forum, $request) {

            $lockedForum = Forum::query()
                ->whereKey($forum->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedForum->user_id == $request->user()->id,
                403
            );

            $lockedForum->delete();
        });

        return redirect()
            ->route('forum.index')
            ->with('success', 'Forum successfully deleted!');
    }

    // Update forum member role
    public function updateMemberRole(
        Request $request,
        Forum $forum,
        int $member
    ) {
        // Only the forum owner can manage roles
        abort_unless(
            $request->user()->id == $forum->user_id,
            403
        );

        $validated = $request->validate([
            'role' => [
                'required',
                Rule::in(['member', 'moderator']),
            ],
        ]);

        // Find membership within this forum
        $membership = $forum->memberships()
            ->where('user_id', $member)
            ->firstOrFail();

        // Protect the owner role
        abort_if(
            $membership->role === 'owner'
            || $membership->user_id == $forum->user_id,
            403
        );

        $membership->update([
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('forum.show', [
                'forum' => $forum,
                'tab' => 'members',
            ])
            ->with('success', 'Member role successfully updated!');
    }

    // Remove forum member
    public function removeMember(
        Request $request,
        Forum $forum,
        int $member
    ) {
        $userId = $request->user()->id;

        $isOwner = $forum->user_id == $userId;

        $isModerator = $forum->memberships()
            ->where('user_id', $userId)
            ->where('role', 'moderator')
            ->exists();

        // Only owner and moderator can remove members
        abort_unless($isOwner || $isModerator, 403);

        $membership = $forum->memberships()
            ->where('user_id', $member)
            ->firstOrFail();

        // Protect owner and prevent self-removal
        abort_if(
            $membership->role === 'owner'
            || $membership->user_id == $forum->user_id
            || $membership->user_id == $userId,
            403
        );

        // Moderator can only remove regular members
        if (!$isOwner) {
            abort_unless($membership->role === 'member', 403);
        }

        $membership->delete();

        return redirect()
            ->route('forum.show', [
                'forum' => $forum,
                'tab' => 'members',
            ])
            ->with('success', 'Member successfully removed!');
    }

}
