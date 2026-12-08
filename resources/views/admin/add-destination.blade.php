
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Destination | Tripora Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #214b69;
            --navy-dark: #193c56;
            --background: #f4f8fb;
            --text: #294b65;
            --muted: #929da5;
            --border: #c9c9c9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        /* HEADER */
        .topbar {
            height: 105px;
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            color: white;
            animation: fadeDown .7s ease both;
        }

        .brand {
            display: flex;
            align-items: center;
        }

        .brand img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
        }

        .admin-profile {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,.6);
        }

        .admin-profile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* MAIN */
        .main-container {
            width: min(1050px, 90%);
            margin: 38px auto 70px;
            animation: fadeUp .8s ease both;
        }

        .page-heading {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .back-button {
            font-size: 25px;
            color: var(--navy);
            text-decoration: none;
            transition: transform .25s ease;
        }

        .back-button:hover {
            transform: translateX(-5px);
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: var(--navy);
        }

        .page-subtitle {
            margin: -17px 0 25px 45px;
            color: var(--muted);
            font-size: 14px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(33, 75, 105, .07);
        }

        /* COVER UPLOAD */
        .cover-upload {
            width: 100%;
            height: 300px;
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            background: #e8eff3;
            cursor: pointer;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            transition: box-shadow .3s ease;
        }

        .cover-upload:hover {
            box-shadow: 0 6px 18px rgba(33, 75, 105, .16);
        }

        .cover-upload img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                rgba(255,255,255,.05),
                rgba(255,255,255,.82)
            );
            z-index: 1;
            display: none;
        }

        .upload-content {
            position: relative;
            z-index: 2;
            padding: 20px;
        }

        .upload-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: var(--navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,.12);
            transition: transform .3s ease;
        }

        .cover-upload:hover .upload-icon {
            transform: scale(1.1);
        }

        .upload-content h3 {
            font-size: 18px;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .upload-content p {
            font-size: 14px;
            color: #858585;
            line-height: 1.6;
        }

        .upload-content .recommended {
            font-size: 13px;
        }

        #coverInput {
            display: none;
        }

        /* FORM FIELDS */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 14px 17px;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            color: var(--text);
            background: white;
            transition: border .25s ease, box-shadow .25s ease;
        }

        .form-group input,
        .form-group select {
            height: 52px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(33, 75, 105, .09);
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #b7b7b7;
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group textarea {
            min-height: 155px;
            resize: vertical;
        }

        /* STATUS */
        .status-section {
            margin-top: 25px;
        }

        .status-section > label {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .status-control {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .switch {
            position: relative;
            width: 76px;
            height: 32px;
            display: inline-block;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            inset: 0;
            border-radius: 30px;
            background: #c7c7c7;
            cursor: pointer;
            transition: .3s;
        }

        .slider::before {
            content: "";
            position: absolute;
            width: 28px;
            height: 28px;
            left: 2px;
            top: 2px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.2);
            transition: .3s;
        }

        .switch input:checked + .slider {
            background: #3d8097;
        }

        .switch input:checked + .slider::before {
            transform: translateX(44px);
        }

        .status-text {
            font-size: 13px;
            color: #333;
        }

        /* BUTTONS */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            min-width: 155px;
            height: 48px;
            padding: 0 22px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        .btn-cancel {
            background: white;
            color: #444;
            border: 1px solid var(--border);
        }

        .btn-cancel:hover {
            background: #f4f4f4;
        }

        .btn-save {
            background: var(--navy);
            color: white;
            border: none;
        }

        .btn-save:hover {
            background: var(--navy-dark);
            box-shadow: 0 5px 12px rgba(33, 75, 105, .2);
        }

        /* ANIMATIONS */
        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 750px) {
            .topbar {
                height: 87px;
                padding: 0 25px;
            }

            .brand img {
                width: 62px;
                height: 62px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .admin-profile {
                width: 46px;
                height: 46px;
            }

            .main-container {
                width: 100%;
                margin: 0 auto;
                padding: 30px 22px 45px;
                background: white;
                border-radius: 38px 38px 0 0;
                min-height: calc(100vh - 87px);
            }

            .page-heading {
                gap: 25px;
                margin-bottom: 25px;
            }

            .page-heading h2 {
                font-size: 23px;
            }

            .page-subtitle {
                display: none;
            }

            .form-card {
                padding: 0;
                box-shadow: none;
                border-radius: 0;
            }

            .cover-upload {
                height: 215px;
                margin-bottom: 12px;
                border-radius: 15px;
            }

            .upload-icon {
                width: 48px;
                height: 48px;
                font-size: 21px;
                margin-bottom: 7px;
            }

            .upload-content h3 {
                font-size: 16px;
            }

            .upload-content p {
                font-size: 13px;
            }

            .upload-content .recommended {
                font-size: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-group label {
                font-size: 14px;
                padding-left: 5px;
            }

            .form-group input,
            .form-group select {
                height: 48px;
            }

            .form-group textarea {
                min-height: 150px;
            }

            .status-section {
                margin-top: 17px;
            }

            .form-actions {
                justify-content: center;
                gap: 12px;
                margin-top: 25px;
            }

            .btn {
                min-width: 0;
                flex: 1;
                height: 47px;
            }
        }

        @media (max-width: 380px) {
            .topbar {
                padding: 0 18px;
            }

            .topbar h1 {
                font-size: 18px;
            }

            .main-container {
                padding-left: 17px;
                padding-right: 17px;
            }

            .form-actions {
                gap: 9px;
            }

            .btn {
                padding: 0 10px;
                font-size: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="topbar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora Logo">
        </a>

        <h1>Dashboard Admin</h1>

        <div class="admin-profile">
            <img src="{{ asset('assets/images/profile.png') }}" alt="Admin Profile">
        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="main-container">

        <div class="page-heading">
            <a href="{{ route('admin.destinations') }}" class="back-button">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <h2>
    {{ isset($destination) ? 'Edit Destination' : 'Add Destination' }}
</h2>
        </div>

        <p class="page-subtitle">
            Add a new destination to your Tripora collection.
        </p>

        <section class="form-card">

            <!-- FORM -->
            
<form
    id="destinationForm"
    action="{{ isset($destination)
        ? route('admin.destinations.update', $destination->id)
        : route('admin.destinations.store') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @if(isset($destination))
        @method('PUT')
    @endif


                <!-- COVER IMAGE -->
                <label class="cover-upload" for="coverInput">

                    <img
    id="coverPreview"
    src="{{ isset($destination) && $destination->cover_image
        ? asset('storage/' . $destination->cover_image)
        : '' }}"
    alt="Destination Cover"
>

                    <div class="cover-overlay" id="coverOverlay"></div>

                    <div class="upload-content">

                        <div class="upload-icon">
                            <i class="fa-solid fa-camera"></i>
                            <i class="fa-solid fa-plus" style="font-size:12px;"></i>
                        </div>

                        <h3>Upload Cover Image</h3>

                        <p>Drag & drop or click to upload</p>

                        <p class="recommended">
                            (Recommended: 1200–600px)
                        </p>

                    </div>

                    <input
                        type="file"
                        id="coverInput"
                        name="cover_image"
                        accept="image/*"
                        required
                    >

                </label>

                <div class="form-grid">

                    <!-- DESTINATION NAME -->
                    <div class="form-group">

                        <label for="destinationName">
                            Destination Name *
                        </label>

                        <input
                            type="text"
                            id="destinationName"
                            name="destination_name"
                            placeholder="e.g. Tokyo"
                            value="{{ old('destination_name', $destination->destination_name ?? '') }}"
                        >

                    </div>

                    <!-- COUNTRY -->
                    <div class="form-group">

                        <label for="country">
                            Country *
                        </label>

                        <select id="country" name="country" required>

                            <option value="" disabled selected>Select Country</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Japan">Japan</option>
                            <option value="France">France</option>
                            <option value="Italy">Italy</option>
                            <option value="Switzerland">Switzerland</option>
                            <option value="United States">United States</option>
                            <option value="Greece">Greece</option>
                            <option value="Thailand">Thailand</option>
                            <option value="South Korea">South Korea</option>
                            <option value="Australia">Australia</option>

                        </select>

                    </div>

                    <!-- DESCRIPTION -->
                    <div class="form-group full">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Write a short description"
                        >{{ old('description') }}</textarea>

                    </div>

                </div>

                
<!-- STATUS -->
<div class="status-section">

    <label>Status</label>

    <div class="status-control">

        <label class="switch">
            <input
                type="checkbox"
                id="statusToggle"
            >
            <span class="slider"></span>
        </label>

        <input
            type="hidden"
            name="status"
            id="statusInput"
            value="draft"
        >

        <span class="status-text" id="statusText">
            Draft
        </span>

    </div>

</div>


                <!-- ACTION BUTTONS -->
                <div class="form-actions">

                    <a
                        href="{{ route('admin.destinations') }}"
                        class="btn btn-cancel"
                    >
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-save">
    {{ isset($destination) ? 'Save Changes' : 'Save Destination' }}
</button>

                </div>

            </form>

        </section>

    </main>

    <!-- JAVASCRIPT -->
    <script>

        // COVER IMAGE PREVIEW
        const coverInput = document.getElementById('coverInput');
        const coverPreview = document.getElementById('coverPreview');
        const coverOverlay = document.getElementById('coverOverlay');

        coverInput.addEventListener('change', function () {

            const file = this.files[0];

            if (file) {

                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    coverPreview.src = event.target.result;
                    coverPreview.style.display = 'block';
                    coverOverlay.style.display = 'block';
                };

                reader.readAsDataURL(file);
            }

        });

        
const statusToggle = document.getElementById('statusToggle');
const statusText = document.getElementById('statusText');
const statusInput = document.getElementById('statusInput');

statusToggle.addEventListener('change', function () {

    if (this.checked) {
        statusText.textContent = 'Published';
        statusInput.value = 'published';
    } else {
        statusText.textContent = 'Draft';
        statusInput.value = 'draft';
    }

});


statusToggle.addEventListener('change', updateDestinationStatus);

updateDestinationStatus();

    </script>

</body>
</html>
