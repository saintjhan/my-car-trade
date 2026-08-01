@props(['id' => 'login-required-modal'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Login required</h2>
            <button type="button" onclick="closeLoginRequiredModal('{{ $id }}')"
                class="text-gray-400 hover:text-gray-600" aria-label="Close">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <p class="mt-3 text-sm text-gray-600">
            You must be logged in to add a car to your watchlist. Please login or create an account to continue.
        </p>

        <div class="mt-5 flex items-center justify-end gap-3">
            <button type="button" onclick="closeLoginRequiredModal('{{ $id }}')"
                class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">
                Close
            </button>
            <a href="{{ route('login') }}"
                class="rounded-md bg-main-600 px-4 py-2 text-sm font-semibold text-white hover:bg-main-700">
                Login
            </a>
        </div>
    </div>
</div>

<script>
    function openLoginRequiredModal(id = 'login-required-modal') {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLoginRequiredModal(id = 'login-required-modal') {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('{{ $id }}');
        if (modalEl) {
            modalEl.addEventListener('click', (event) => {
                if (event.target === modalEl) {
                    closeLoginRequiredModal('{{ $id }}');
                }
            });
        }
    });
</script>