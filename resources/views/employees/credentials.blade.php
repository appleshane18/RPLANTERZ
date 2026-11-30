<x-app-layout>
    <div class="mx-auto max-w-xl p-6">
        <h2 class="mb-4 text-lg font-semibold text-green-700">Account Created Successfully</h2>

        <p class="mb-2">Ibigay ang credentials na ito sa employee:</p>

        <div class="mb-4 rounded bg-gray-100 p-4">
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Temporary Password:</strong> {{ $tempPassword }}</p>
        </div>

        <p class="text-sm text-gray-600">
            Note: Ipapakita lang ito ngayon — hindi na ito makikita ulit. Required baguhin
            ng employee ang password na ito sa unang login.
        </p>

        <a href="{{ route('owner.employees.index') }}" class="mt-4 inline-block text-blue-600 underline">
            Back to Employee List
        </a>
    </div>
</x-app-layout>
