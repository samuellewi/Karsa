
<!-- Project Members -->
<section class="rounded-xl border border-gray-200 bg-white p-6">

    <!-- Members Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                <span class="material-icon">groups</span>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-900">
                    Team Members
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    View everyone in this project.
                </p>

            </div>

        </div>

        <span class="rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-600">

            {{ $memberCount }}/{{ $maxMembers }} members

        </span>

    </div>

    <!-- Membership Capacity -->
    <div class="mt-6 rounded-lg border border-gray-100 bg-gray-50 p-4">

        <div class="flex items-center justify-between">

            <p class="text-sm font-medium text-gray-700">
                Team Capacity
            </p>

            <span class="text-sm font-medium text-blue-600">
                {{ round($progress) }}%
            </span>

        </div>

        <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">

            <div class="h-full rounded-full bg-blue-500 transition-all duration-300"
                style="width: {{ $progress }}%;">

            </div>

        </div>

        <p class="mt-2 text-xs text-gray-500">
            {{ $availableSlots }} spots available
        </p>

    </div>

    <!-- Members Table -->
    <div class="mt-6 overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="border-b border-gray-200 text-xs font-medium uppercase text-gray-500">

                <tr>

                    <th scope="col" class="px-4 py-3">
                        Name
                    </th>

                    <th scope="col" class="px-4 py-3">
                        Major
                    </th>

                    <th scope="col" class="px-4 py-3">
                        Role
                    </th>

                    <th scope="col" class="px-4 py-3">
                        Joined Date
                    </th>

                    @if ($isOwner)
                        <th scope="col" class="px-4 py-3 text-right">
                            Actions
                        </th>
                    @endif

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                <!-- Project Owner -->
                <tr class="transition hover:bg-gray-50">

                    <td class="px-4 py-4">

                        <div class="flex items-center gap-3">

                            <x-profile-avatar
                                :user="$project->user"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">

                                {{ mb_strtoupper(mb_substr($project->user?->name ?? 'U', 0, 1)) }}

                            </x-profile-avatar>

                            <div class="min-w-0">

                                <p class="font-medium text-gray-900">

                                    {{ $project->user?->name ?? 'Unknown user' }}

                                    @if ($isOwner)

                                        <span class="ml-1 text-xs font-normal text-gray-400">
                                            (You)
                                        </span>

                                    @endif

                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Project Creator
                                </p>

                            </div>

                        </div>

                    </td>

                    <td class="px-4 py-4 text-gray-600">

                        {{ $project->user?->major ?? 'Not specified' }}

                    </td>

                    <td class="px-4 py-4">

                        <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2.5 py-1.5 text-xs font-medium text-blue-600">

                            <span class="material-icon text-sm">
                                verified_user
                            </span>

                            Owner

                        </span>

                    </td>

                    <td class="whitespace-nowrap px-4 py-4 text-gray-600">

                        {{ $project->created_at?->format('M d, Y') ?? '—' }}

                    </td>
                    @if ($isOwner)
                        <td class="px-4 py-4 text-right text-gray-400">
                            &mdash;
                        </td>
                    @endif
                </tr>

                <!-- Joined Members -->
                @foreach ($project->members as $member)

                    <tr class="transition hover:bg-gray-50">

                        <td class="px-4 py-4">

                            <div class="flex items-center gap-3">

                                <x-profile-avatar
                                    :user="$member"
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-600">

                                    {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}

                                </x-profile-avatar>

                                <div class="min-w-0">

                                    <p class="font-medium text-gray-900">

                                        {{ $member->name }}

                                        @if (auth()->id() == $member->id)

                                            <span class="ml-1 text-xs font-normal text-gray-400">
                                                (You)
                                            </span>

                                        @endif

                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Team Member
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-4 py-4 text-gray-600">

                            {{ $member->major ?? 'Not specified' }}

                        </td>

                        <td class="px-4 py-4">

                            <span class="inline-flex items-center gap-1 rounded-md bg-gray-100 px-2.5 py-1.5 text-xs font-medium text-gray-600">

                                <span class="material-icon text-sm">
                                    person
                                </span>

                                Member

                            </span>

                        </td>

                        <td class="whitespace-nowrap px-4 py-4 text-gray-600">

                            {{ $member->pivot->created_at?->format('M d, Y') ?? '—' }}

                        </td>
                            @if ($isOwner)
                                <td class="whitespace-nowrap px-4 py-4 text-right">

                                    <form
                                        action="{{ route('projects.members.remove', [
                                            'project' => $project->id,
                                            'member' => $member->id
                                        ]) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to remove this member from the project?');">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:border-red-300 hover:bg-red-50">

                                            <span class="material-icon text-base">
                                                person_remove
                                            </span>

                                            Remove

                                        </button>

                                    </form>

                                </td>
                            @endif
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <!-- Empty State -->
    @if ($project->members->isEmpty())

        <div class="mt-6 flex flex-col items-center justify-center rounded-lg border border-dashed border-gray-200 bg-gray-50 px-4 py-10 text-center">

            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-400">

                <span class="material-icon"
                    style="font-size: 30px;">
                    group_add
                </span>

            </div>

            <h3 class="mt-4 text-sm font-semibold text-gray-900">
                No other members yet
            </h3>

            <p class="mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                New team members will appear here once they join
                this project.
            </p>

        </div>

    @endif

    <!-- Membership Information -->
    <div class="mt-6 flex items-start gap-2 rounded-lg bg-blue-50 p-4">

        <span class="material-icon text-blue-500">
            info
        </span>

        <p class="text-xs leading-relaxed text-blue-700">
            The project owner is included in the total team capacity.
            Only the owner and joined members can access this workspace.
        </p>

    </div>

</section>
