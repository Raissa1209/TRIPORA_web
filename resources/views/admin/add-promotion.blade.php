
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Promotion | Tripora Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f8fb;
            color: #214b69;
        }

        header {
            height: 90px;
            background: #214b69;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        header h1 {
            font-family: 'Playfair Display', serif;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3e9;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .save {
            background: #214b69;
            color: white;
        }

        .cancel {
            background: #e8eef2;
            color: #214b69;
        }

        .error {
            color: #d63031;
            font-size: 12px;
            margin-top: 5px;
        }

        .current-image {
            max-width: 180px;
            display: block;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<header>
    <h1>Promo</h1>
</header>

<main class="container">

    <h2>{{ isset($promotion) ? 'Edit Promotion' : 'Add Promotion' }}</h2>

    <form
        action="{{ isset($promotion) ? route('admin.promotions.update', $promotion->id) : route('admin.promotions.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @if(isset($promotion))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Promotion Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $promotion->title ?? '') }}"
                required
            >
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Discount (%)</label>
            <input
                type="number"
                name="discount"
                min="1"
                max="100"
                value="{{ old('discount', $promotion->discount ?? '') }}"
                required
            >
            @error('discount') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description">{{ old('description', $promotion->description ?? '') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Start Date</label>
            <input
                type="date"
                name="start_date"
                value="{{ old('start_date', isset($promotion) ? $promotion->start_date->format('Y-m-d') : '') }}"
                required
            >
            @error('start_date') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>End Date</label>
            <input
                type="date"
                name="end_date"
                value="{{ old('end_date', isset($promotion) ? $promotion->end_date->format('Y-m-d') : '') }}"
                required
            >
            @error('end_date') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Promotion Image</label>
            <input
                type="file"
                name="image"
                accept="image/*"
                {{ isset($promotion) ? '' : 'required' }}
            >

            @if(isset($promotion) && $promotion->image)
                <img
                    src="{{ asset('storage/' . $promotion->image) }}"
                    class="current-image"
                    alt="Current promotion image"
                >
            @endif

            @error('image') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Promotion Status</label>
            <select name="is_active" required>
                <option value="1"
                    {{ old('is_active', $promotion->is_active ?? 1) == 1 ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0"
                    {{ old('is_active', $promotion->is_active ?? 1) == 0 ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="buttons">
            <a href="{{ route('admin.promotions') }}" class="btn cancel">
                Cancel
            </a>

            <button type="submit" class="btn save">
                {{ isset($promotion) ? 'Update Promotion' : 'Save Promotion' }}
            </button>
        </div>

    </form>

</main>

</body>
</html>
