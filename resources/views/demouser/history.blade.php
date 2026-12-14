<x-default-layout>
    <div class="main-content">
        <div class="page-content">

            <div class="container-fluid">
                <h3 class="fw-bold mb-4">
                    <i class="bx bx-history"></i> Demo User Password History
                </h3>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-secondary">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <!-- <th>Old Password (hashed)</th> -->
                                        <th>New Password</th>
                                        <th>Old Password</th>
                                        <th>Changed At</th>
                                        <th>Expire At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                               
                                                 <strong>{{ $item->user->name ?? 'N/A'}}</strong><br>
                                            </td>
                                            <td>
                                               
                                                <small>{{ $item->user->email ?? 'N/A'}}</small>
                                            </td>
                                         
                                            <!-- <td>
                                                <code>{{ $item->old_password ?? 'N/A' }}</code>
                                            </td> -->
                                            <td class="fw-bold text-primary">
                                                {{ $item->new_password ?? 'N/A'}}
                                            </td>
                                            <td class="fw-bold text-danger">
                                                {{ $item->old_password_plain ?? 'N/A' }}
                                            </td>
                                         <td>{{ $item->changed_at->format('d-m-Y h:i:s A') }}</td>
                                        <td>{{ $item->changed_at->addHours(120)->format('d-m-Y h:i:s A') }}</td>

                                               <td>
                                                    <div class="d-flex gap-4">
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-primary copy-btn"
                                                            data-username="{{ $item->user->email }}"
                                                            data-password="{{ $item->new_password }}">
                                                            Copy
                                                        </button>
                                                
                                                        <form action="{{ route('demo.reset', $item->user->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                Reset Password
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>


                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</x-default-layout>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.copy-btn').forEach(button => {
        button.addEventListener('click', function () {

            const username = this.dataset.username;
            const password = this.dataset.password;

            if (!username || !password) {
                alert('Username or Password missing!');
                return;
            }

            const text = `Username: ${username}\nPassword: ${password}`;

            // Modern clipboard API
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text)
                    .then(() => alert('Copied successfully!'))
                    .catch(() => fallbackCopy(text));
            } else {
                fallbackCopy(text);
            }
        });
    });

    function fallbackCopy(text) {
        const textarea = document.createElement("textarea");
        textarea.value = text;
        textarea.style.position = "fixed";
        textarea.style.opacity = "0";
        document.body.appendChild(textarea);
        textarea.focus();
        textarea.select();

        try {
            document.execCommand('copy');
            alert('Copied successfully!');
        } catch (err) {
            alert('Copy failed!');
        }

        document.body.removeChild(textarea);
    }
});
</script>
