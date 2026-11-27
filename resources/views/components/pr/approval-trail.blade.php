@props([
    'request' => 'request',
    'members' => '$store.pr.members',
    'state' => 'state',
])
{{-- Escada de alçada e histórico de aprovação — porte de
     components/pr/ApprovalTrail.tsx. --}}
<div x-data="{
        get req() { return {{ $request }} },
        get members() { return {{ $members }} },
        get s() { return {{ $state }} },
        capOf(role) { return Math.max(0, ...this.members.filter((m) => m.role === role).map((m) => m.limit)); },
    }"
    class="space-y-5">
    <div class="rounded-xl border border-themed p-4">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <p class="text-sm font-semibold text-heading" x-text="$t('approval.ladderTitle')"></p>
            <p class="text-sm font-bold text-heading" x-text="$currency(s.value)"></p>
        </div>
        <p class="mt-1 text-xs text-muted" x-text="$t('approval.ladderHint', { count: s.requiredRoles.length })"></p>

        <ol class="mt-4 space-y-3">
            <template x-for="(role, i) in s.requiredRoles" :key="role">
                <li class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                        :class="s.approvedRoles.includes(role)
                            ? 'bg-success-500 text-white'
                            : (s.nextRole === role && !s.rejected)
                                ? 'bg-warning-500 text-white'
                                : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400'">
                        <template x-if="s.approvedRoles.includes(role)">
                            <x-icon name="check" :size="14" />
                        </template>
                        <template x-if="!s.approvedRoles.includes(role)">
                            <span x-text="i + 1"></span>
                        </template>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-heading">
                            <span x-text="$t('roles.' + role)"></span>
                            <span class="ml-2 text-xs font-normal text-muted"
                                x-text="$t('approval.limitUpTo', { value: $currency(capOf(role)) })"></span>
                        </p>
                        <p class="text-xs text-muted"
                            x-text="s.approvedRoles.includes(role)
                                ? $t('approval.signed')
                                : (s.nextRole === role && !s.rejected)
                                    ? $t('approval.waitingOn', { names: s.nextApprovers.map((m) => m.name).join(', ') || '—' })
                                    : $t('approval.notReached')"></p>
                    </div>
                </li>
            </template>
        </ol>

        <div class="mt-4 rounded-lg px-3 py-2.5 text-xs font-medium"
            :class="s.rejected
                ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
                : s.done
                    ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                    : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'"
            x-text="s.rejected
                ? $t('approval.rejectedBy', { name: s.rejectedBy?.name ?? '—' })
                : s.done
                    ? $t('approval.complete')
                    : $t('approval.missing', { role: s.nextRole ? $t('roles.' + s.nextRole) : '—' })"></div>
    </div>

    <div>
        <p class="mb-3 text-sm font-semibold text-heading" x-text="$t('approval.historyTitle')"></p>
        <template x-if="req.approvals.length === 0">
            <p class="rounded-lg border border-dashed border-themed px-4 py-6 text-center text-xs text-muted"
                x-text="$t('approval.historyEmpty')"></p>
        </template>
        <template x-if="req.approvals.length > 0">
            <ul class="space-y-3">
                <template x-for="(a, i) in req.approvals" :key="a.memberId + '-' + i">
                    <li class="flex items-start gap-3">
                        <x-ui.avatar src="$q.memberById(members, a.memberId)?.avatar" name="$q.memberById(members, a.memberId)?.name ?? '—'" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-heading">
                                <span x-text="$q.memberById(members, a.memberId)?.name ?? '—'"></span>
                                <span class="ml-2 text-xs font-semibold"
                                    :class="a.ok ? 'text-success-600 dark:text-success-500' : 'text-error-600 dark:text-error-500'"
                                    x-text="a.ok ? $t('approval.approvedTag') : $t('approval.rejectedTag')"></span>
                            </p>
                            <p class="text-xs text-muted"
                                x-text="($q.memberById(members, a.memberId) ? $t('roles.' + $q.memberById(members, a.memberId).role) : '—') + ' · ' + $date(a.at)"></p>
                            <template x-if="a.note">
                                <p class="mt-1 text-xs text-body" x-text="a.note"></p>
                            </template>
                        </div>
                    </li>
                </template>
            </ul>
        </template>
    </div>
</div>
