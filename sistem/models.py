# sistem/models.py
from django.db import models
from django.utils import timezone

class Dosen(models.Model):
    nama = models.CharField(max_length=100)
    keahlian = models.TextField()

    def __str__(self):
        return self.nama

class Mahasiswa(models.Model):
    nama = models.CharField(max_length=100)
    nim = models.CharField(max_length=20, unique=True)

    def __str__(self):
        return self.nama

class Rekomendasi(models.Model):
    mahasiswa = models.ForeignKey(Mahasiswa, on_delete=models.CASCADE)
    dosen = models.ForeignKey(Dosen, on_delete=models.CASCADE)
    skor = models.FloatField()
    tanggal = models.DateTimeField(default=timezone.now)

    def __str__(self):
        return f"{self.mahasiswa.nama} → {self.dosen.nama} ({self.skor})"
