<div class="grid grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded shadow">
        <div class="text-sm font-medium">Total Community Members</div>
        <div class="text-2xl font-bold">{{ $this->getData()['total'] }}</div>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <div class="text-sm font-medium">Pending Verification</div>
        <div class="text-2xl font-bold">{{ $this->getData()['pending'] }}</div>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <div class="text-sm font-medium">Verification Rate</div>
        <div class="text-2xl font-bold">{{ $this->getData()['verification_rate'] }}%</div>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <div class="text-sm font-medium">This Month Registered</div>
        <div class="text-2xl font-bold">{{ $this->getData()['this_month_registered'] }}</div>
    </div>
</div>
