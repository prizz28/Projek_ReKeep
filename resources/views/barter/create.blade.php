<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Barter | ReKeep</title>

    <link rel="stylesheet" href="{{ asset('css/materials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-detail.css') }}">
</head>
<body>

@include('partials.navbar')

<main class="detail-section">
    <div class="container">

        <a href="{{ route('materials.show', $material->id) }}" class="back-link">
            ← Kembali ke Detail Material
        </a>

        <div class="detail-card">
            <div class="detail-content">

                <h1>Ajukan Barter Material</h1>

                <p>
                    Kamu akan menawarkan salah satu material milikmu
                    untuk ditukar dengan material berikut:
                </p>

                <h2>{{ $material->name }}</h2>

                <p>
                    Pemilik: {{ $material->user->name ?? 'Pengguna' }}
                </p>

                @if($myMaterials->isEmpty())
                    <p>
                        Kamu belum memiliki material yang tersedia untuk barter.
                    </p>

                    <a href="{{ route('materials.create') }}" class="btn-request">
                        Tambahkan Material
                    </a>
                @else
                    <form
                        action="{{ route('barter.store', $material->id) }}"
                        method="POST"
                    >
                        @csrf

                        <div class="form-group">
                            <label for="offered_material_id">
                                Pilih Material yang Kamu Tawarkan
                            </label>

                            <select
                                name="offered_material_id"
                                id="offered_material_id"
                                required
                            >
                                <option value="">-- Pilih material milikmu --</option>

                                @foreach($myMaterials as $myMaterial)
                                    <option
                                        value="{{ $myMaterial->id }}"
                                        {{ old('offered_material_id') == $myMaterial->id ? 'selected' : '' }}
                                    >
                                        {{ $myMaterial->name }}
                                        — {{ $myMaterial->quantity }} {{ $myMaterial->unit }}
                                        — {{ $myMaterial->condition }}
                                    </option>
                                @endforeach
                            </select>

                            @error('offered_material_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message">
                                Pesan Penawaran (Opsional)
                            </label>

                            <textarea
                                name="message"
                                id="message"
                                rows="4"
                                maxlength="1000"
                                placeholder="Contoh: Saya ingin menukar kertas bekas saya dengan botol plastik ini."
                            >{{ old('message') }}</textarea>

                            @error('message')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-request">
                            Kirim Penawaran Barter
                        </button>
                    </form>
                @endif

            </div>
        </div>

    </div>
</main>

@include('partials.footer')

</body>
</html>