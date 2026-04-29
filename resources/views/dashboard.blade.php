<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
    body {
        font-family: 'Roboto', 'sans serif';
        min-height: 100vh;
        background-color: #edf5f7;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 30px;
        margin: 0;
    }

    .glass {
        width: 100%;
        max-width: 420px;
        margin: 16px;
        padding: 20px;
        border-radius: 10px;
        background-color: white;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        color: #333;
    }

    .header h6 {
        margin: 0;
        font-weight: 600;
        font-size: 16px;
    }

    .note-card {
        background-color: #edf5f7;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
        color: #333;
    }

    .note-title {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .note-content {
        font-size: 0.8rem;
        opacity: 0.85;
        margin-bottom: 10px;
    }

    .fab {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #00530e;
        color: #f1f1f1;
        font-size: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .fab:hover {
        background-color: #0a7524;
        transform: scale(1.05);
        transition: transform 0.2s;
        color: #f1f1f1;
    }

    .empty-message {
        color: #666;
        text-align: center;
        opacity: 0.8;
        margin-top: 20px;
    }

    .add-note-card {
        background-color: #edf5f7;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
        color: #333;
    }

    .add-note-card input,
    .add-note-card textarea {
        background-color: white;
        border: 1px solid #ddd;
        color: #333;
        border-radius: 10px;
        padding: 8px 12px;
        width: 100%;
        margin-bottom: 8px;
        font-family: 'Roboto', 'sans serif';
    }

    .add-note-card input:focus,
    .add-note-card textarea:focus {
        outline: none;
        border-color: #00530e;
        box-shadow: 0 0 0 2px rgba(0, 83, 14, 0.1);
    }

    .add-note-card input::placeholder,
    .add-note-card textarea::placeholder {
        color: #999;
    }

    .btn-primary {
        background-color: #00530e;
        border: none;
        color: #f1f1f1;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        width: 100%;
        font-family: 'Roboto', 'sans serif';
    }

    .btn-primary:hover {
        background-color: #0a7524;
        transform: scale(1.02);
        transition: transform 0.2s;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
        font-family: 'Roboto', 'sans serif';
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        transform: scale(1.02);
        transition: transform 0.2s;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        color: white;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
        width: 100%;
        font-family: 'Roboto', 'sans serif';
    }

    .btn-danger:hover {
        background-color: #c82333;
        transform: scale(1.02);
        transition: transform 0.2s;
    }

    form {
        margin: 0;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    .mt-2 {
        margin-top: 8px;
    }
</style>
</head>
<body>
    <div class="glass">
        <!-- Header -->
        <div class="header">
            <h6>
                @php $user = auth()->user(); @endphp
                @if($user->role == 1)
                    Hello,{{ $user->name }}, these are all the notes and their authors
                @else
                    Hello, {{ $user->name }}, these are your notes
                @endif
            </h6>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-secondary"><i class="fa fa-sign-out"></i> Logout</button>
            </form>
        </div>

        <!-- Add Note Form -->
        <div class="add-note-card">
            <form method="POST" action="/notes">
                @csrf
                <div class="mb-2">
                    <input type="text" name="title" class="form-control" 
                           placeholder="Title" required>
                </div>
                <div class="mb-2">
                    <textarea name="content" class="form-control" rows="3" 
                              placeholder="Content" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fa fa-plus"></i> Add Note</button>
            </form>
        </div>

        <!-- Notes List -->
        @if(isset($notes) && count($notes) > 0)
            @foreach($notes as $note)
                <div class="note-card">
                    <div class="note-title">{{ $note->title }}</div>
                    <div class="note-content">{{ $note->content }}</div>

                    @if(auth()->user()->role == 1)
                        <small class="text-dark">
                            <strong>Author:</strong> {{ $note->user->name }}
                        </small>
                    @endif

                    <form method="POST" action="/notes/{{ $note->id }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger w-100"><i class="fa fa-trash"></i> Delete</button>
                    </form>
                </div>
            @endforeach
        @else
            <div class="empty-message">No notes yet. Add one above!</div>
        @endif
    </div>

    <!-- Floating Action Button -->
    <a href="#" class="fab" title="Quick Add">+</a>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>