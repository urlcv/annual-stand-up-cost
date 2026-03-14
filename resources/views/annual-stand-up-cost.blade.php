{{--
  Annual Stand-up Cost Calculator — fully client-side Alpine.js tool.
  Formula: attendees × duration × salary × 48 weeks (240 stand-ups/year).
--}}
<div
    x-data="annualStandUpCostCalculator()"
    x-cloak
    class="space-y-6"
>
    {{-- Context strip --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Annual stand-up cost calculator</p>
            <p class="mt-1 text-sm text-gray-600">See how much your daily stand-ups cost the company per year.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 border border-blue-200 px-3 py-1.5 text-xs text-blue-900">
            <span class="inline-flex h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
            <span x-text="`${durationMinutes} min × ${weeksPerYear} weeks × attendees`"></span>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Attendees --}}
            <div>
                <label for="asuc-attendees" class="block text-sm font-medium text-gray-700 mb-1">Attendees</label>
                <input
                    type="number"
                    id="asuc-attendees"
                    min="1"
                    step="1"
                    x-model.number="attendees"
                    @input="recalculate()"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="e.g. 8"
                />
                <p class="mt-1.5 text-xs text-gray-500">People in the daily stand-up.</p>
            </div>

            {{-- Salary --}}
            <div>
                <label for="asuc-salary" class="block text-sm font-medium text-gray-700 mb-1">Salary (annual)</label>
                <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                    <select
                        x-model="currency"
                        @change="recalculate()"
                        class="shrink-0 border-0 border-r border-gray-200 bg-gray-50 pl-3 pr-8 py-2.5 text-sm text-gray-700 focus:ring-0 appearance-none bg-no-repeat bg-[length:0.75rem_0.75rem] bg-[right_0.4rem_center]"
                        style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E&quot;);"
                        aria-label="Currency"
                    >
                        <option value="£">£ GBP</option>
                        <option value="€">€ EUR</option>
                        <option value="$">$ USD</option>
                    </select>
                    <input
                        type="number"
                        id="asuc-salary"
                        min="0"
                        step="1000"
                        x-model.number="salary"
                        @input="recalculate()"
                        class="block w-full min-w-0 border-0 px-3 py-2.5 text-sm focus:ring-0"
                        placeholder="e.g. 55000"
                    />
                </div>
                <p class="mt-1.5 text-xs text-gray-500">Average per person.</p>
            </div>

            {{-- Duration --}}
            <div>
                <label for="asuc-duration" class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                <input
                    type="number"
                    id="asuc-duration"
                    min="5"
                    max="60"
                    step="5"
                    x-model.number="durationMinutes"
                    @input="recalculate()"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="15"
                />
                <p class="mt-1.5 text-xs text-gray-500">Try 10 vs 20 to compare the impact.</p>
            </div>

            {{-- Working weeks --}}
            <div>
                <label for="asuc-weeks" class="block text-sm font-medium text-gray-700 mb-1">Working weeks per year</label>
                <input
                    type="number"
                    id="asuc-weeks"
                    min="1"
                    max="52"
                    step="1"
                    x-model.number="weeksPerYear"
                    @input="recalculate()"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="48"
                />
                <p class="mt-1.5 text-xs text-gray-500">Used to convert salary to hourly rate (default 48).</p>
            </div>
        </div>
    </div>

    {{-- Result --}}
    <template x-if="hasValidInput">
        <div class="space-y-5">
            <div class="bg-slate-950 text-slate-50 rounded-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-70 pointer-events-none"
                     style="background-image: radial-gradient(circle at 0% 0%, rgba(56,189,248,.15), transparent 55%), radial-gradient(circle at 100% 100%, rgba(107,114,128,.35), transparent 55%);">
                </div>
                <div class="relative p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1.5">Estimated annual cost</p>
                        <p class="text-2xl sm:text-3xl font-semibold tracking-tight">
                            <span x-text="headline"></span>
                        </p>
                        <p class="mt-2 text-xs text-slate-300" x-text="subtitle"></p>
                    </div>
                    <button
                        type="button"
                        @click="copyHeadline()"
                        class="inline-flex items-center justify-center gap-1.5 rounded-full border border-slate-500/60 bg-slate-900/60 text-xs px-3 py-1.5 text-slate-50 hover:bg-slate-800 transition-colors"
                        x-text="copyHeadlineFeedback"
                    ></button>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4 text-sm text-gray-700">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Per stand-up</p>
                        <p class="font-semibold text-gray-900" x-text="perStandUpLabel"></p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Per week</p>
                        <p class="font-semibold text-gray-900" x-text="perWeekLabel"></p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Per person (annual)</p>
                        <p class="font-semibold text-gray-900" x-text="perPersonAnnualLabel"></p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    <span x-text="`Assumes ${durationMinutes}-minute stand-ups, 5 days per week, 37.5 hours/week. Rough estimate for average salary.`"></span>
                </p>
            </div>
        </div>
    </template>

    {{-- Empty / invalid state --}}
    <template x-if="!hasValidInput">
        <div class="text-center py-8 text-gray-400 text-sm rounded-xl border border-dashed border-gray-200 bg-gray-50">
            Enter attendee count and average salary to see how much your daily stand-ups cost per year.
        </div>
    </template>
</div>

@push('scripts')
<script>
function annualStandUpCostCalculator() {
    const HOURS_PER_WEEK = 37.5;

    return {
        attendees: 6,
        salary: 55000,
        currency: '£',
        durationMinutes: 15,
        weeksPerYear: 48,

        annualCost: 0,
        perStandUpCost: 0,
        perWeekCost: 0,
        perPersonAnnualCost: 0,

        copyHeadlineFeedback: 'Copy headline',

        init() {
            this.recalculate();
        },

        get hasValidInput() {
            return this.attendees > 0 && this.salary > 0 && this.durationMinutes > 0 && this.weeksPerYear > 0;
        },

        get hourlyRatePerPerson() {
            const totalHoursPerYear = this.weeksPerYear * HOURS_PER_WEEK;
            return this.salary / totalHoursPerYear;
        },

        get headline() {
            if (!this.hasValidInput) return '';
            const rounded = Math.round(this.annualCost);
            const value = rounded.toLocaleString(undefined, { maximumFractionDigits: 0 });
            return `Your daily stand-ups cost the company ${this.currency}${value} per year.`;
        },

        get subtitle() {
            if (!this.hasValidInput) return '';
            const peopleLabel = this.attendees === 1 ? 'person' : 'people';
            return `${this.attendees} ${peopleLabel} × ${this.durationMinutes} min/day × ${this.weeksPerYear} weeks × ${this.currency}${this.salary.toLocaleString()} avg.`;
        },

        get perStandUpLabel() {
            if (!this.hasValidInput) return '';
            return `${this.currency}${this.perStandUpCost.toFixed(2)} per stand-up`;
        },

        get perWeekLabel() {
            if (!this.hasValidInput) return '';
            return `${this.currency}${this.perWeekCost.toFixed(2)} per week`;
        },

        get perPersonAnnualLabel() {
            if (!this.hasValidInput) return '';
            return `${this.currency}${Math.round(this.perPersonAnnualCost).toLocaleString()} each`;
        },

        recalculate() {
            if (!this.hasValidInput) {
                this.annualCost = 0;
                this.perStandUpCost = 0;
                this.perWeekCost = 0;
                this.perPersonAnnualCost = 0;
                return;
            }

            const hoursPerStandUp = this.durationMinutes / 60;
            const standUpsPerYear = this.weeksPerYear * 5;
            const ratePerPerson = this.hourlyRatePerPerson;

            this.perStandUpCost = this.attendees * hoursPerStandUp * ratePerPerson;
            this.annualCost = this.perStandUpCost * standUpsPerYear;
            this.perWeekCost = this.perStandUpCost * 5;
            this.perPersonAnnualCost = hoursPerStandUp * ratePerPerson * standUpsPerYear;
        },

        copyHeadline() {
            if (!this.hasValidInput || !navigator.clipboard) return;
            navigator.clipboard.writeText(this.headline).then(() => {
                this.copyHeadlineFeedback = 'Copied!';
                setTimeout(() => { this.copyHeadlineFeedback = 'Copy headline'; }, 2000);
            });
        },
    };
}
</script>
@endpush
