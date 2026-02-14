<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 font-sans flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl max-w-sm w-full text-center">
        <img src="{{ asset($data['profile']) }}" alt="Foto Profil" class="w-32 h-32 rounded-full mx-auto border-4 border-blue-500 object-cover mb-4">
        
        <h1 class="text-2xl font-bold text-slate-800">{{ $data['nama'] }}</h1>
        <p class="text-blue-600 font-medium mb-4">{{ $data['asal_sekolah'] }}</p>
        
        <div class="text-left space-y-2 text-slate-600">
            <p><strong>Alamat:</strong> {{ $data['alamat'] }}</p>
            <p><strong>Bio:</strong> {{ $data['bio'] }}</p>
        </div>
    </div>

</body>
</html>