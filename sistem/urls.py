# sistem/urls.py
from django.urls import path
from . import views

urlpatterns = [
    path("api/rekomendasi/", views.api_rekomendasi, name="api_rekomendasi"),
    path('login/', views.login_view, name='login'),
    path('logout/', views.logout_view, name='logout'),  # ✅ Tambah ini
    path('dashboard/mahasiswa/', views.dashboard_mahasiswa, name='dashboard_mahasiswa'),
    path('dashboard/dosen/', views.dashboard_dosen, name='dashboard_dosen'),
    path('dashboard/admin/', views.dashboard_admin, name='dashboard_admin'),

]
