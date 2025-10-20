# sistem/views.py
from django.http import JsonResponse
from django.views.decorators.csrf import csrf_exempt
from .models import Dosen, Mahasiswa, Rekomendasi
from .rekomendasi import rekomendasi_dosen
from django.shortcuts import redirect
from django.contrib.auth import logout
from django.shortcuts import render, redirect
from django.contrib.auth import authenticate, login, logout
from django.contrib import messages
from django.shortcuts import render



@csrf_exempt 
def api_rekomendasi(request):
    if request.method == "POST":
        judul = request.POST.get("judul").strip()
        abstrak = request.POST.get("abstrak").strip()
        mahasiswa_id = request.POST.get("mahasiswa_id").strip()

        # Ambil data dosen dari DB
        dosen_data = list(Dosen.objects.values("nama", "keahlian").order_by('id'))

        # Jalankan fungsi rekomendasi
        hasil = rekomendasi_dosen(judul, abstrak, dosen_data)

        # Simpan ke tabel rekomendasi
        mahasiswa = Mahasiswa.objects.get(id=mahasiswa_id)
        for h in hasil:
            dosen_obj = Dosen.objects.get(nama=h["nama"])
            Rekomendasi.objects.create(mahasiswa=mahasiswa, dosen=dosen_obj, skor=h["skor"])

        return JsonResponse({"status": "success", "hasil": hasil}, safe=False)

    return JsonResponse({"error": "Gunakan metode POST"})

def login_view(request):
    if request.method == "POST":
        username = request.POST.get("username")
        password = request.POST.get("password")

        user = authenticate(request, username=username, password=password)
        if user is not None:
            login(request, user)
            return redirect("home")  # ganti dengan halaman setelah login
        else:
            messages.error(request, "Username atau password salah.")
    
    return render(request, "login.html")  # buat template login.html

def logout_view(request):
    logout(request)  # hapus session
    return redirect('login.html')  # arahkan kembali ke halaman login
