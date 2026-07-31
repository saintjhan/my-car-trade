@props(['id' => 'verify-email-modal'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Verify your email</h2>
            <button type="button" onclick="closeVerifyEmailModal('{{ $id }}')"
                class="text-gray-400 hover:text-gray-600" aria-label="Close">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <p class="mt-3 text-sm text-gray-600">
            You need to verify your email address before you can do that. We sent a verification link to
            <span class="font-medium text-gray-900">{{ auth()->user()?->email }}</span> when you registered.
            Check your inbox, or resend the link below.
        </p>

        @if (session('verification_email_sent'))
            <p class="mt-3 rounded-md bg-green-50 px-3 py-2 text-sm text-green-700">
                A new verification link has been sent to your email address.
            </p>
        @endif

        <div class="mt-5 flex items-center justify-end gap-3">
            <button type="button" onclick="closeVerifyEmailModal('{{ $id }}')"
                class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">
                Close
            </button>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="rounded-md bg-main-600 px-4 py-2 text-sm font-semibold text-white hover:bg-main-700">
                    Resend email
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openVerifyEmailModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVerifyEmailModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        @if (session('show_verify_email_modal') || session('verification_email_sent'))
            openVerifyEmailModal('{{ $id }}');
        @endif

        const modalEl = document.getElementById('{{ $id }}');
        if (modalEl) {
            modalEl.addEventListener('click', (event) => {
                if (event.target === modalEl) {
                    closeVerifyEmailModal('{{ $id }}');
                }
            });
        }
    });
</script>
