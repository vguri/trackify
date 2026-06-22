<x-app-layout>
    <x-slot name="title">{{ $issue->title }}</x-slot>

    {{-- Breadcrumb + header --}}
    <div class="mb-6">
        <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-3">
            <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
            <span>/</span>
            <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-600 transition-colors">{{ $project->name }}</a>
            <span>/</span>
            <span class="text-zinc-600 truncate max-w-xs">{{ $issue->title }}</span>
        </nav>
        <div class="flex items-start justify-between gap-4">
            <h1 class="text-2xl font-bold text-zinc-900 leading-tight">{{ $issue->title }}</h1>
            <a href="{{ route('projects.issues.edit', [$project, $issue]) }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-600 hover:bg-zinc-50 hover:border-zinc-300 transition-colors">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                </svg>
                Edit
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Description --}}
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5">
                <h2 class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-3">Description</h2>
                @if ($issue->description)
                    <p class="text-sm text-zinc-700 leading-relaxed whitespace-pre-wrap">{{ $issue->description }}</p>
                @else
                    <p class="text-sm text-zinc-400 italic">No description provided.</p>
                @endif
            </div>

            {{-- Tags panel --}}
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5"
                 x-data="tagManager({{ $issue->id }}, {{ json_encode($issue->tags->pluck('id')) }}, {{ json_encode($allTags) }})">

                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Tags</h2>
                    <button @click="open = true"
                            class="text-xs text-emerald-600 hover:text-emerald-700 font-medium transition-colors">
                        Manage tags
                    </button>
                </div>

                {{-- Current tags --}}
                <div id="tags-display" class="flex flex-wrap gap-2 min-h-[24px]">
                    <template x-for="tag in selectedTags" :key="tag.id">
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium border"
                              :style="`background-color: ${tag.color}20; color: ${tag.color}; border-color: ${tag.color}40`"
                              x-text="tag.name"></span>
                    </template>
                    <span x-show="selectedTags.length === 0" class="text-xs text-zinc-400 italic">No tags attached</span>
                </div>

                {{-- Tag modal --}}
                <div x-show="open" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     @keydown.escape.window="open = false">
                    <div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm" @click="open = false"></div>
                    <div class="relative bg-white rounded-xl shadow-xl border border-zinc-200 w-full max-w-sm p-6"
                         @click.stop>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-zinc-900">Manage tags</h3>
                            <button @click="open = false" class="text-zinc-400 hover:text-zinc-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-2 max-h-64 overflow-y-auto mb-4">
                            <template x-for="tag in allTags" :key="tag.id">
                                <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-zinc-50 cursor-pointer">
                                    <input type="checkbox" :value="tag.id"
                                           :checked="selectedIds.includes(tag.id)"
                                           @change="toggleTag(tag.id)"
                                           class="h-4 w-4 rounded border-zinc-300 text-emerald-500 focus:ring-emerald-400">
                                    <span class="flex items-center gap-2 flex-1">
                                        <span class="h-2.5 w-2.5 rounded-full inline-block" :style="`background-color: ${tag.color}`"></span>
                                        <span class="text-sm text-zinc-700" x-text="tag.name"></span>
                                    </span>
                                </label>
                            </template>
                        </div>

                        <div class="flex gap-2">
                            <button @click="open = false"
                                    class="flex-1 px-3 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-600 hover:bg-zinc-50 transition-colors">
                                Cancel
                            </button>
                            <button @click="saveTags()"
                                    :disabled="saving"
                                    class="flex-1 px-3 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors disabled:opacity-60">
                                <span x-text="saving ? 'Saving…' : 'Save'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Comments --}}
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5"
                 x-data="commentManager({{ $issue->id }})">

                <h2 class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-4">Comments
                    <span class="ml-1 text-zinc-300 font-normal normal-case" x-text="`(${total})`"></span>
                </h2>

                {{-- New comment form --}}
                <form @submit.prevent="addComment" class="mb-6">
                    <div class="space-y-3">
                        <div>
                            <input type="text" x-model="form.author_name" placeholder="Your name"
                                   class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition"
                                   :class="errors.author_name ? 'border-red-400' : ''">
                            <p x-show="errors.author_name" x-text="errors.author_name" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div>
                            <textarea x-model="form.body" rows="3"
                                      placeholder="Write a comment…"
                                      class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition resize-none"
                                      :class="errors.body ? 'border-red-400' : ''"></textarea>
                            <p x-show="errors.body" x-text="errors.body" class="mt-1 text-xs text-red-600"></p>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" :disabled="submitting"
                                    class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors disabled:opacity-60">
                                <span x-text="submitting ? 'Posting…' : 'Post comment'"></span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Comments list --}}
                <div id="comments-list" class="space-y-4">
                    <template x-if="loading && comments.length === 0">
                        <div class="flex justify-center py-6">
                            <div class="h-5 w-5 rounded-full border-2 border-zinc-200 border-t-emerald-500 animate-spin"></div>
                        </div>
                    </template>

                    <template x-if="!loading && comments.length === 0">
                        <p class="text-center text-sm text-zinc-400 py-6">No comments yet. Be the first to comment.</p>
                    </template>

                    <template x-for="comment in comments" :key="comment.id">
                        <div class="flex gap-3">
                            <div class="h-8 w-8 rounded-full bg-zinc-100 text-zinc-500 text-xs font-semibold flex items-center justify-center shrink-0 uppercase select-none"
                                 x-text="comment.author_name.charAt(0)"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm font-medium text-zinc-900" x-text="comment.author_name"></span>
                                    <span class="text-xs text-zinc-400" x-text="formatDate(comment.created_at)"></span>
                                </div>
                                <p class="text-sm text-zinc-600 leading-relaxed whitespace-pre-wrap" x-text="comment.body"></p>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Load more --}}
                <div x-show="nextPage" class="mt-4 text-center">
                    <button @click="loadMore()" :disabled="loading"
                            class="text-sm text-emerald-600 hover:text-emerald-700 font-medium transition-colors disabled:opacity-50">
                        <span x-text="loading ? 'Loading…' : 'Load more comments'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">

            {{-- Metadata --}}
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5">
                <h2 class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-4">Details</h2>
                <dl class="space-y-3">
                    <div class="flex items-center justify-between">
                        <dt class="text-xs text-zinc-500">Status</dt>
                        <dd>@include('partials.status-badge', ['status' => $issue->status])</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-xs text-zinc-500">Priority</dt>
                        <dd>@include('partials.priority-badge', ['priority' => $issue->priority])</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-xs text-zinc-500">Project</dt>
                        <dd>
                            <a href="{{ route('projects.show', $project) }}" class="text-xs text-emerald-600 hover:underline">
                                {{ $project->name }}
                            </a>
                        </dd>
                    </div>
                    @if ($issue->due_date)
                        <div class="flex items-center justify-between">
                            <dt class="text-xs text-zinc-500">Due date</dt>
                            <dd class="text-xs {{ $issue->due_date->isPast() && $issue->status !== 'closed' ? 'text-red-500 font-medium' : 'text-zinc-700' }}">
                                {{ $issue->due_date->format('M j, Y') }}
                            </dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <dt class="text-xs text-zinc-500">Created</dt>
                        <dd class="text-xs text-zinc-500">{{ $issue->created_at->format('M j, Y') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Assignees --}}
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5"
                 x-data="assigneeManager({{ $issue->id }}, {{ json_encode($issue->assignees->pluck('id')) }}, {{ json_encode($allUsers) }})">

                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Assignees</h2>
                    <button @click="open = true"
                            class="text-xs text-emerald-600 hover:text-emerald-700 font-medium transition-colors">
                        Manage
                    </button>
                </div>

                <div class="space-y-2 min-h-[24px]">
                    <template x-for="user in selectedUsers" :key="user.id">
                        <div class="flex items-center gap-2">
                            <span class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold flex items-center justify-center uppercase select-none"
                                  x-text="user.name.charAt(0)"></span>
                            <span class="text-sm text-zinc-700" x-text="user.name"></span>
                        </div>
                    </template>
                    <span x-show="selectedUsers.length === 0" class="text-xs text-zinc-400 italic">Nobody assigned</span>
                </div>

                {{-- Assignee modal --}}
                <div x-show="open" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     @keydown.escape.window="open = false">
                    <div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm" @click="open = false"></div>
                    <div class="relative bg-white rounded-xl shadow-xl border border-zinc-200 w-full max-w-sm p-6" @click.stop>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-zinc-900">Manage assignees</h3>
                            <button @click="open = false" class="text-zinc-400 hover:text-zinc-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-1 max-h-64 overflow-y-auto mb-4">
                            <template x-for="user in allUsers" :key="user.id">
                                <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-zinc-50 cursor-pointer">
                                    <input type="checkbox" :value="user.id"
                                           :checked="selectedIds.includes(user.id)"
                                           @change="toggleUser(user.id)"
                                           class="h-4 w-4 rounded border-zinc-300 text-emerald-500 focus:ring-emerald-400">
                                    <div class="flex items-center gap-2 flex-1">
                                        <span class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold flex items-center justify-center uppercase"
                                              x-text="user.name.charAt(0)"></span>
                                        <div>
                                            <p class="text-sm text-zinc-700" x-text="user.name"></p>
                                            <p class="text-xs text-zinc-400" x-text="user.email"></p>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>

                        <div class="flex gap-2">
                            <button @click="open = false"
                                    class="flex-1 px-3 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-600 hover:bg-zinc-50 transition-colors">
                                Cancel
                            </button>
                            <button @click="saveAssignees()"
                                    :disabled="saving"
                                    class="flex-1 px-3 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors disabled:opacity-60">
                                <span x-text="saving ? 'Saving…' : 'Save'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

@push('scripts')
<script>
const CSRF  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const BASE  = '{{ url("/") }}';
const PID   = {{ $project->id }};
const IID   = {{ $issue->id }};

function tagManager(issueId, initialIds, allTags) {
    return {
        open:        false,
        saving:      false,
        allTags:     allTags,
        selectedIds: [...initialIds],
        get selectedTags() {
            return this.allTags.filter(t => this.selectedIds.includes(t.id));
        },
        toggleTag(id) {
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(i => i !== id);
            } else {
                this.selectedIds.push(id);
            }
        },
        async saveTags() {
            this.saving = true;
            try {
                const res = await fetch(`${BASE}/projects/${PID}/issues/${IID}/tags`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ tag_ids: this.selectedIds }),
                });
                const data = await res.json();
                this.allTags.forEach(t => {
                    const found = data.tags.find(dt => dt.id === t.id);
                    if (found) Object.assign(t, found);
                });
                this.selectedIds = data.tags.map(t => t.id);
                this.open = false;
            } finally {
                this.saving = false;
            }
        },
    };
}

function assigneeManager(issueId, initialIds, allUsers) {
    return {
        open:          false,
        saving:        false,
        allUsers:      allUsers,
        selectedIds:   [...initialIds],
        get selectedUsers() {
            return this.allUsers.filter(u => this.selectedIds.includes(u.id));
        },
        toggleUser(id) {
            if (this.selectedIds.includes(id)) {
                this.selectedIds = this.selectedIds.filter(i => i !== id);
            } else {
                this.selectedIds.push(id);
            }
        },
        async saveAssignees() {
            this.saving = true;
            try {
                const res = await fetch(`${BASE}/projects/${PID}/issues/${IID}/assignees`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ user_ids: this.selectedIds }),
                });
                const data = await res.json();
                this.selectedIds = data.assignees.map(u => u.id);
                this.allUsers.forEach(u => {
                    const found = data.assignees.find(au => au.id === u.id);
                    if (found) Object.assign(u, found);
                });
                this.open = false;
            } finally {
                this.saving = false;
            }
        },
    };
}

function commentManager(issueId) {
    return {
        comments:   [],
        total:      0,
        nextPage:   null,
        loading:    false,
        submitting: false,
        form:       { author_name: '', body: '' },
        errors:     {},

        async init() {
            await this.loadComments(`${BASE}/projects/${PID}/issues/${IID}/comments`);
        },

        async loadComments(url) {
            this.loading = true;
            try {
                const res  = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.comments  = [...this.comments, ...data.comments];
                this.nextPage  = data.next_page;
                this.total     = data.total;
            } finally {
                this.loading = false;
            }
        },

        async loadMore() {
            if (this.nextPage) await this.loadComments(this.nextPage);
        },

        async addComment() {
            this.errors = {};
            this.submitting = true;
            try {
                const res = await fetch(`${BASE}/projects/${PID}/issues/${IID}/comments`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });

                if (res.status === 422) {
                    const data = await res.json();
                    Object.keys(data.errors || {}).forEach(k => {
                        this.errors[k] = data.errors[k][0];
                    });
                    return;
                }

                const data = await res.json();
                this.comments.unshift(data.comment);
                this.total++;
                this.form = { author_name: '', body: '' };
            } finally {
                this.submitting = false;
            }
        },

        formatDate(iso) {
            return new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        },
    };
}
</script>
@endpush
