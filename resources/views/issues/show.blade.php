<x-app-layout>
    <x-slot name="title">{{ $issue->title }}</x-slot>

    {{-- Back + header --}}
    <div class="mb-6">
        <a href="{{ route('projects.show', $project) }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-3">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            {{ $project->name }}
        </a>
        <div class="flex items-start justify-between gap-4">
            <h1 class="text-2xl font-bold text-zinc-100 leading-tight">{{ $issue->title }}</h1>
            <div class="flex items-center gap-2 shrink-0">
                @can('update', $project)
                <a href="{{ route('projects.issues.edit', [$project, $issue]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-zinc-700 text-sm font-medium text-zinc-300 hover:bg-zinc-800 transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                    </svg>
                    Edit
                </a>
                @endcan
                @can('delete', $project)
                <form method="POST" action="{{ route('projects.issues.destroy', [$project, $issue]) }}"
                      onsubmit="return confirm('Delete this issue? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-red-900 text-sm font-medium text-red-400 hover:bg-red-900/30 transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                        Delete
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Main column --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Description --}}
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5">
                <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-3">Description</h2>
                @if ($issue->description)
                    <p class="text-sm text-zinc-300 leading-relaxed whitespace-pre-wrap">{{ $issue->description }}</p>
                @else
                    <p class="text-sm text-zinc-600 italic">No description provided.</p>
                @endif
            </div>

            {{-- Tags --}}
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Tags</h2>
                    <button type="button" onclick="openTagModal()"
                            class="text-xs text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                        Manage tags
                    </button>
                </div>
                <div id="tag-list" class="flex flex-wrap gap-2 min-h-[24px]"></div>
            </div>

            {{-- Comments --}}
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5">
                <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-4">
                    Comments <span class="text-zinc-700 font-normal normal-case" id="comment-count"></span>
                </h2>

                <form id="comment-form" class="mb-6">
                    <div class="space-y-3">
                        <textarea id="comment-body" rows="3" placeholder="Write a comment…"
                                  class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition resize-none"></textarea>
                        <p id="error-body" class="text-xs text-red-400 hidden"></p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-zinc-500">Posting as <span class="text-zinc-300 font-medium">{{ auth()->user()->name }}</span></span>
                            <button type="submit" id="comment-submit"
                                    class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors disabled:opacity-60">
                                Post comment
                            </button>
                        </div>
                    </div>
                </form>

                <div id="comment-list" class="space-y-5">
                    <div id="comment-loading" class="flex justify-center py-6">
                        <div class="h-5 w-5 rounded-full border-2 border-zinc-700 border-t-emerald-500 animate-spin"></div>
                    </div>
                    <p id="comment-empty" class="text-center text-sm text-zinc-600 py-4 hidden">No comments yet. Be the first!</p>
                </div>

                <div id="load-more-wrap" class="mt-5 text-center hidden">
                    <button type="button" id="load-more-btn"
                            class="text-sm text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                        Load more comments
                    </button>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">

            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5">
                <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-4">Details</h2>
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
                            <a href="{{ route('projects.show', $project) }}" class="text-xs text-emerald-400 hover:underline">
                                {{ $project->name }}
                            </a>
                        </dd>
                    </div>
                    @if ($issue->status === 'closed')
                        <div class="flex items-center justify-between">
                            <dt class="text-xs text-zinc-500">Closed on</dt>
                            <dd class="text-xs text-emerald-500">
                                {{ ($issue->closed_at ?? $issue->updated_at)->format('M j, Y') }}
                            </dd>
                        </div>
                    @elseif ($issue->due_date)
                        <div class="flex items-center justify-between">
                            <dt class="text-xs text-zinc-500">Due date</dt>
                            <dd class="text-xs {{ $issue->due_date->isPast() ? 'text-red-400 font-medium' : 'text-zinc-300' }}">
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
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Assignees</h2>
                    <button type="button" onclick="openAssigneeModal()"
                            class="text-xs text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                        Manage
                    </button>
                </div>
                <div id="assignee-list" class="space-y-2.5 min-h-[24px]"></div>
            </div>

        </div>
    </div>

    {{-- Tag modal --}}
    <div id="tag-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeTagModal()"></div>
        <div class="relative bg-zinc-900 rounded-xl shadow-2xl border border-zinc-700 w-full max-w-sm p-6" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-zinc-100">Manage tags</h3>
                <button type="button" onclick="closeTagModal()" class="text-zinc-500 hover:text-zinc-300 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="tag-modal-list" class="space-y-1 max-h-64 overflow-y-auto mb-4"></div>
            <div class="flex gap-2">
                <button type="button" onclick="closeTagModal()"
                        class="flex-1 px-3 py-2 rounded-lg border border-zinc-700 text-sm font-medium text-zinc-300 hover:bg-zinc-800 transition-colors">
                    Cancel
                </button>
                <button type="button" id="save-tags-btn" onclick="saveTags()"
                        class="flex-1 px-3 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                    Save
                </button>
            </div>
        </div>
    </div>

    {{-- Assignee modal --}}
    <div id="assignee-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeAssigneeModal()"></div>
        <div class="relative bg-zinc-900 rounded-xl shadow-2xl border border-zinc-700 w-full max-w-sm p-6" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-zinc-100">Manage assignees</h3>
                <button type="button" onclick="closeAssigneeModal()" class="text-zinc-500 hover:text-zinc-300 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="assignee-modal-list" class="space-y-1 max-h-64 overflow-y-auto mb-4"></div>
            <div class="flex gap-2">
                <button type="button" onclick="closeAssigneeModal()"
                        class="flex-1 px-3 py-2 rounded-lg border border-zinc-700 text-sm font-medium text-zinc-300 hover:bg-zinc-800 transition-colors">
                    Cancel
                </button>
                <button type="button" id="save-assignees-btn" onclick="saveAssignees()"
                        class="flex-1 px-3 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                    Save
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    const _CSRF      = document.querySelector('meta[name="csrf-token"]').content;
    const _BASE      = '{{ url("") }}';
    const _PID       = {{ $project->id }};
    const _IID       = {{ $issue->id }};
    const _USER_NAME = {!! json_encode(auth()->user()->name) !!};
    const _ALL_TAGS  = {!! json_encode($allTags->map(fn($t) => ['id'=>$t->id,'name'=>$t->name,'color'=>$t->color]), JSON_HEX_TAG) !!};
    const _ALL_USERS = {!! json_encode($allUsers->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'email'=>$u->email,'department'=>$u->department,'job_title'=>$u->job_title,'avatar_color'=>$u->avatar_color]), JSON_HEX_TAG) !!};

    let _selectedTagIds  = {!! json_encode($issue->tags->pluck('id')->values()) !!};
    let _selectedUserIds = {!! json_encode($issue->assignees->pluck('id')->values()) !!};

    function apiHeaders() {
        return { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': _CSRF, 'Accept': 'application/json' };
    }

    // ─── Tags ──────────────────────────────────────────────────────────────────

    function renderTagList() {
        const el = document.getElementById('tag-list');
        if (_selectedTagIds.length === 0) {
            el.innerHTML = '<span class="text-xs text-zinc-600 italic">No tags attached</span>';
            return;
        }
        el.innerHTML = _ALL_TAGS
            .filter(t => _selectedTagIds.includes(t.id))
            .map(t => `<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                            style="background-color:${t.color}18;color:${t.color}">${escHtml(t.name)}</span>`)
            .join('');
    }

    function openTagModal() {
        document.getElementById('tag-modal-list').innerHTML = _ALL_TAGS.map(t => `
            <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-zinc-800 cursor-pointer">
                <input type="checkbox" data-id="${t.id}" ${_selectedTagIds.includes(t.id) ? 'checked' : ''}
                       class="h-4 w-4 rounded border-zinc-600 bg-zinc-800 accent-emerald-500">
                <span class="h-2.5 w-2.5 rounded-full shrink-0" style="background-color:${t.color}"></span>
                <span class="text-sm text-zinc-200">${escHtml(t.name)}</span>
            </label>`).join('');
        document.getElementById('tag-modal').style.display = 'flex';
    }

    function closeTagModal() {
        document.getElementById('tag-modal').style.display = 'none';
    }

    async function saveTags() {
        const btn = document.getElementById('save-tags-btn');
        btn.disabled = true; btn.textContent = 'Saving…';
        const ids = [...document.querySelectorAll('#tag-modal-list input:checked')].map(cb => +cb.dataset.id);
        try {
            const res  = await fetch(`${_BASE}/projects/${_PID}/issues/${_IID}/tags`, {
                method: 'PUT', headers: apiHeaders(), body: JSON.stringify({ tag_ids: ids }),
            });
            const data = await res.json();
            _selectedTagIds = data.tags.map(t => t.id);
            renderTagList();
            closeTagModal();
        } catch (e) { console.error(e); }
        finally { btn.disabled = false; btn.textContent = 'Save'; }
    }

    // ─── Assignees ─────────────────────────────────────────────────────────────

    function renderAssigneeList() {
        const el       = document.getElementById('assignee-list');
        const selected = _ALL_USERS.filter(u => _selectedUserIds.includes(u.id));
        if (selected.length === 0) {
            el.innerHTML = '<span class="text-xs text-zinc-600 italic">Nobody assigned</span>';
            return;
        }
        el.innerHTML = selected.map(u => {
            const color    = u.avatar_color || '#10b981';
            const initials = u.name.split(' ').map(w => w[0]).slice(0,2).join('').toUpperCase();
            return `<a href="/team/${u.id}" class="flex items-center gap-2.5 group">
                <span class="h-7 w-7 rounded-full text-xs font-bold flex items-center justify-center uppercase shrink-0 ring-2 ring-zinc-900"
                      style="background-color:${color}22;color:${color}">${initials}</span>
                <div class="min-w-0">
                    <p class="text-sm text-zinc-200 truncate group-hover:text-emerald-400 transition-colors">${escHtml(u.name)}</p>
                    <p class="text-xs text-zinc-500 truncate">${escHtml(u.job_title || u.department || '')}</p>
                </div>
            </a>`;
        }).join('');
    }

    function openAssigneeModal() {
        document.getElementById('assignee-modal-list').innerHTML = _ALL_USERS.map(u => {
            const color    = u.avatar_color || '#10b981';
            const initials = u.name.split(' ').map(w => w[0]).slice(0,2).join('').toUpperCase();
            return `<label class="flex items-center gap-3 p-2 rounded-lg hover:bg-zinc-800 cursor-pointer">
                <input type="checkbox" data-id="${u.id}" ${_selectedUserIds.includes(u.id) ? 'checked' : ''}
                       class="h-4 w-4 rounded border-zinc-600 bg-zinc-800 accent-emerald-500">
                <span class="h-7 w-7 rounded-full text-xs font-bold flex items-center justify-center uppercase shrink-0"
                      style="background-color:${color}22;color:${color}">${initials}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-zinc-200 truncate">${escHtml(u.name)}</p>
                    <p class="text-xs text-zinc-500 truncate">${escHtml(u.department || '')}</p>
                </div>
            </label>`;
        }).join('');
        document.getElementById('assignee-modal').style.display = 'flex';
    }

    function closeAssigneeModal() {
        document.getElementById('assignee-modal').style.display = 'none';
    }

    async function saveAssignees() {
        const btn = document.getElementById('save-assignees-btn');
        btn.disabled = true; btn.textContent = 'Saving…';
        const ids = [...document.querySelectorAll('#assignee-modal-list input:checked')].map(cb => +cb.dataset.id);
        try {
            const res  = await fetch(`${_BASE}/projects/${_PID}/issues/${_IID}/assignees`, {
                method: 'PUT', headers: apiHeaders(), body: JSON.stringify({ user_ids: ids }),
            });
            const data = await res.json();
            _selectedUserIds = data.assignees.map(u => u.id);
            renderAssigneeList();
            closeAssigneeModal();
        } catch (e) { console.error(e); }
        finally { btn.disabled = false; btn.textContent = 'Save'; }
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { closeTagModal(); closeAssigneeModal(); }
    });

    // ─── Comments ──────────────────────────────────────────────────────────────

    let _nextPage        = null;
    let _totalComments   = 0;
    let _spinnerRemoved  = false;

    function removeSpinner() {
        if (_spinnerRemoved) return;
        _spinnerRemoved = true;
        const el = document.getElementById('comment-loading');
        if (el) el.remove();
    }

    function escHtml(str) {
        return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function commentEl(c) {
        const initials = (c.author_name || '?').charAt(0).toUpperCase();
        const date     = new Date(c.created_at).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' });
        return `<div class="flex gap-3">
            <div class="h-8 w-8 rounded-full bg-zinc-800 text-zinc-400 text-xs font-bold flex items-center justify-center shrink-0 ring-1 ring-zinc-700 uppercase select-none">${initials}</div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-sm font-semibold text-zinc-200">${escHtml(c.author_name)}</span>
                    <span class="text-xs text-zinc-600">${date}</span>
                </div>
                <p class="text-sm text-zinc-400 leading-relaxed whitespace-pre-wrap">${escHtml(c.body)}</p>
            </div>
        </div>`;
    }

    function updateCommentCount() {
        document.getElementById('comment-count').textContent = _totalComments ? `(${_totalComments})` : '';
    }

    async function loadComments(url) {
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            removeSpinner();
            if (!res.ok) {
                document.getElementById('comment-empty').textContent = 'Could not load comments.';
                document.getElementById('comment-empty').classList.remove('hidden');
                return;
            }
            const data = await res.json();
            const list = document.getElementById('comment-list');
            data.comments.forEach(c => list.insertAdjacentHTML('beforeend', commentEl(c)));
            _totalComments = data.total;
            _nextPage      = data.next_page;
            updateCommentCount();
            if (_totalComments === 0) document.getElementById('comment-empty').classList.remove('hidden');
            document.getElementById('load-more-wrap').classList.toggle('hidden', !_nextPage);
        } catch (e) {
            removeSpinner();
            document.getElementById('comment-empty').textContent = 'Could not load comments.';
            document.getElementById('comment-empty').classList.remove('hidden');
            console.error(e);
        }
    }

    document.getElementById('load-more-btn').addEventListener('click', async () => {
        if (!_nextPage) return;
        const btn = document.getElementById('load-more-btn');
        btn.textContent = 'Loading…'; btn.disabled = true;
        await loadComments(_nextPage);
        btn.textContent = 'Load more comments'; btn.disabled = false;
    });

    document.getElementById('comment-form').addEventListener('submit', async e => {
        e.preventDefault();
        const bodyEl    = document.getElementById('comment-body');
        const submitBtn = document.getElementById('comment-submit');
        const errBody   = document.getElementById('error-body');

        errBody.classList.add('hidden');
        bodyEl.classList.remove('border-red-500');
        submitBtn.disabled = true; submitBtn.textContent = 'Posting…';

        try {
            const res = await fetch(`${_BASE}/projects/${_PID}/issues/${_IID}/comments`, {
                method: 'POST', headers: apiHeaders(),
                body: JSON.stringify({ author_name: _USER_NAME, body: bodyEl.value }),
            });

            if (res.status === 422) {
                const data = await res.json();
                if (data.errors?.body) {
                    errBody.textContent = data.errors.body[0];
                    errBody.classList.remove('hidden');
                    bodyEl.classList.add('border-red-500');
                }
                return;
            }

            if (!res.ok) { console.error('HTTP', res.status); return; }

            const data = await res.json();
            const list = document.getElementById('comment-list');
            document.getElementById('comment-empty').classList.add('hidden');
            list.insertAdjacentHTML('afterbegin', commentEl(data.comment));
            _totalComments++;
            updateCommentCount();
            bodyEl.value = '';
        } catch (e) {
            console.error(e);
        } finally {
            submitBtn.disabled = false; submitBtn.textContent = 'Post comment';
        }
    });

    // Init
    renderTagList();
    renderAssigneeList();
    loadComments(`${_BASE}/projects/${_PID}/issues/${_IID}/comments`);
    </script>
    @endpush

</x-app-layout>
