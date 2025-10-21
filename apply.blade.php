<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başvuru Formu</title>
    <style>
        /* ======== Global ======== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h4 {
            color: #2f3640;
            border-bottom: 2px solid #00a8ff;
            padding-bottom: 5px;
            margin-bottom: 15px;
            margin-top: 30px;
        }
        /* ======== Form Container ======== */
        form {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        /* ======== Inputs ======== */
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced6e0;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #00a8ff;
            box-shadow: 0 0 6px rgba(0,168,255,0.3);
        }
        /* ======== Labels ======== */
        label {
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }
        /* ======== Buttons ======== */
        button {
            background-color: #00a8ff;
            color: #fff;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            background-color: #0097e6;
            transform: translateY(-2px);
        }
        /* ======== Grid System ======== */
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .col-md-3 { flex: 0 0 25%; }
        .col-md-4 { flex: 0 0 33.33%; }
        .col-md-6 { flex: 0 0 50%; }
        .col-12 { flex: 0 0 100%; }
        @media (max-width: 768px) {
            .col-md-6, .col-md-4, .col-md-3 { flex: 0 0 100%; }
        }
        /* ======== Error Styling ======== */
        .invalid-feedback { color: #e84118; font-size: 0.85rem; margin-top: 2px; }
        /* ======== Alert ======== */
        .alert { padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .alert-success { background-color: #4cd137; color: #fff; }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="post">
        @csrf

        {{-- Kişisel Bilgiler --}}
        <h4>Kişisel Bilgiler</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Ad</label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Soyad</label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Telefon</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label>Doğum Tarihi</label>
                <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror" value="{{ old('dob') }}">
                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label>Cinsiyet</label>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                    <option value="">Seçiniz</option>
                    <option value="Erkek" {{ old('gender')=='Erkek'?'selected':'' }}>Erkek</option>
                    <option value="Kadın" {{ old('gender')=='Kadın'?'selected':'' }}>Kadın</option>
                    <option value="Diğer" {{ old('gender')=='Diğer'?'selected':'' }}>Diğer</option>
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label>Medeni Durum</label>
                <select name="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                    <option value="">Seçiniz</option>
                    <option value="Bekar" {{ old('marital_status')=='Bekar'?'selected':'' }}>Bekar</option>
                    <option value="Evli" {{ old('marital_status')=='Evli'?'selected':'' }}>Evli</option>
                    <option value="Diğer" {{ old('marital_status')=='Diğer'?'selected':'' }}>Diğer</option>
                </select>
                @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Adres Bilgileri --}}
        <h4>Adres Bilgileri</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Şehir</label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}">
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Ülke</label>
                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country') }}">
                @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label>Adres</label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Eğitim Bilgileri --}}
        <h4>Eğitim Bilgileri</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Okul</label>
                <input type="text" name="education_school" class="form-control @error('education_school') is-invalid @enderror" value="{{ old('education_school') }}">
                @error('education_school')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Bölüm</label>
                <input type="text" name="education_department" class="form-control @error('education_department') is-invalid @enderror" value="{{ old('education_department') }}">
                @error('education_department')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label>Başlangıç Yılı</label>
                <input type="number" name="education_start" class="form-control @error('education_start') is-invalid @enderror" value="{{ old('education_start') }}">
                @error('education_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label>Mezuniyet Yılı</label>
                <input type="number" name="education_end" class="form-control @error('education_end') is-invalid @enderror" value="{{ old('education_end') }}">
                @error('education_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- İş Deneyimi --}}
        <h4>İş Deneyimi</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Firma Adı</label>
                <input type="text" name="experience_company" class="form-control @error('experience_company') is-invalid @enderror" value="{{ old('experience_company') }}">
                @error('experience_company')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Pozisyon</label>
                <input type="text" name="experience_position" class="form-control @error('experience_position') is-invalid @enderror" value="{{ old('experience_position') }}">
                @error('experience_position')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Başlangıç Tarihi</label>
                <input type="date" name="experience_start" class="form-control @error('experience_start') is-invalid @enderror" value="{{ old('experience_start') }}">
                @error('experience_start')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Bitiş Tarihi</label>
                <input type="date" name="experience_end" class="form-control @error('experience_end') is-invalid @enderror" value="{{ old('experience_end') }}">
                @error('experience_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Yetenekler & Sertifikalar --}}
        <h4>Yetenekler & Sertifikalar</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Yetenekler</label>
                <input type="text" name="skills" class="form-control @error('skills') is-invalid @enderror" value="{{ old('skills') }}">
                @error('skills')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Diller</label>
                <input type="text" name="languages" class="form-control @error('languages') is-invalid @enderror" value="{{ old('languages') }}">
                @error('languages')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Sertifikalar</label>
                <input type="text" name="certifications" class="form-control @error('certifications') is-invalid @enderror" value="{{ old('certifications') }}">
                @error('certifications')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Sosyal & Portföy --}}
        <h4>Sosyal ve Portföy</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <label>LinkedIn</label>
                <input type="url" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror" value="{{ old('linkedin') }}">
                @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label>GitHub</label>
                <input type="url" name="github" class="form-control @error('github') is-invalid @enderror" value="{{ old('github') }}">
                @error('github')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label>Portföy Linki</label>
                <input type="url" name="portfolio" class="form-control @error('portfolio') is-invalid @enderror" value="{{ old('portfolio') }}">
                @error('portfolio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Referanslar & Ek Bilgiler --}}
        <h4>Referanslar & Ek Bilgiler</h4>
        <div class="row g-3">
            <div class="col-md-6">
                <label>Referans 1</label>
                <input type="text" name="reference1" class="form-control @error('reference1') is-invalid @enderror" value="{{ old('reference1') }}">
                @error('reference1')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label>Referans 2</label>
                <input type="text" name="reference2" class="form-control @error('reference2') is-invalid @enderror" value="{{ old('reference2') }}">
                @error('reference2')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label>Ek Bilgi</label>
                <textarea name="additional_info" class="form-control @error('additional_info') is-invalid @enderror">{{ old('additional_info') }}</textarea>
                @error('additional_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <button class="btn btn-primary mt-4" type="submit">Başvur</button>
    </form>
</body>
</html>
