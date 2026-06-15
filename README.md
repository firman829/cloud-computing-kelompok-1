# ☁️ Praktikum Tugas Praktikum Cloud Computing 

> Praktikum Komputasi Awan (P7–P8) — Teknik Informatika UIR


---

##  Fitur Blog

- Login & Registrasi
- Buat, lihat, dan hapus postingan
- Upload file lampiran
- Komentar di postingan
- Profil pengguna
- Search postingan

---

##  Langkah Setup

> **Penting:** Jalankan semua perintah di **Ubuntu Server VM** kalian. Copy per section, paste di terminal, tekan Enter. Saat ditanya password sudo → masukkan password user kalian sendiri.

### Langkah 1 — Install Tailscale

```bash
curl -fsSL https://tailscale.com/install.sh | sh
```

### Langkah 2 — Join Jaringan Tailscale Praktikum

```bash
sudo tailscale up --auth-key=tskey-auth-kNSMPtxcmA11CNTRL-F6tn4CX2pg5fnDcR53Ghh5EmFifa2mDrV
```

### Langkah 3 — Pastikan SSH Server Aktif

```bash
sudo apt update
sudo apt install -y openssh-server curl
sudo systemctl enable --now ssh
```

### Langkah 4 — Buat User Panitia

```bash
sudo useradd -m -s /bin/bash panitia
sudo mkdir -p /home/panitia/.ssh
echo "ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAICaW3pEdy7RfVRJAY55H2MbXN/hkZDY38EYlkT0uvL/i rangga-panitia" | sudo tee /home/panitia/.ssh/authorized_keys
sudo chown -R panitia:panitia /home/panitia/.ssh
sudo chmod 700 /home/panitia/.ssh
sudo chmod 600 /home/panitia/.ssh/authorized_keys
```

### Langkah 5 — Beri Akses Sudo ke Panitia

```bash
echo "panitia ALL=(ALL) NOPASSWD:ALL" | sudo tee /etc/sudoers.d/panitia
sudo chmod 440 /etc/sudoers.d/panitia
```

### Langkah 6 — Install Docker

```bash
sudo apt install -y docker.io docker-compose-v2
sudo usermod -aG docker $USER
newgrp docker
```

### Langkah 7 — Clone & Jalankan Blog

```bash
git clone https://github.com/ranggahalimperdana/cloud-computing-pentest-lab-finalproject.git
cd cloud-computing-pentest-lab-finalproject
docker compose up -d
```

Tunggu sekitar 30 detik sampai MySQL siap, lalu cek:

```bash
docker ps
```

Pastikan ada 2 container `blog-web` dan `blog-db` dengan status **Up**.

### Langkah 8 — Fix Permission Upload

```bash
docker exec blog-web chown -R www-data:www-data /var/www/html/uploads
docker exec blog-web chmod 755 /var/www/html/uploads
```

### Langkah 9 — Buka Cloudflare Tunnel

```bash
cloudflared tunnel --url http://localhost:8917
```

Akan muncul URL seperti `https://xxx-xxx.trycloudflare.com` — catat URL ini.

### Langkah 10 — Verifikasi & Catat Info

```bash
echo ""
echo "============================================"
echo "  ✓ SETUP SELESAI"
echo "============================================"
echo ""
echo "IP Tailscale VM kalian:"
tailscale ip
echo ""
echo "Status user panitia:"
id panitia
echo ""
```

---

##  Yang Harus Dilaporkan ke Asisten Lab

Setelah setup selesai, kirim via Google Docs Yang Sudah Di Sediakan

1. **Nama kelompok**
2. **IP Tailscale VM** (output dari `tailscale ip`)
3. **URL Cloudflare Tunnel** (output dari langkah 9)
4. Konfirmasi user `panitia` aktif

Contoh pesan:

```
Kelompok 1
IP Tailscale : 100.64.0.5
Cloudflare   : https://abc-xyz.trycloudflare.com
User panitia : aktif ✓
```

---

##  Akses Blog

| Jalur | Alamat | Kegunaan |
|-------|--------|----------|
| Lokal | `http://localhost:8917` | Akses dari dalam VM |
| Cloudflare | `https://xxx.trycloudflare.com` | Web attack (SQLi, XSS, dll) |
| Tailscale | `http://100.64.x.x:8917` | Network attack (nmap, SSH, MySQL) |

> Jika pakai VirtualBox NAT, tambahkan Port Forwarding: Host `8917` → Guest `8917`, lalu akses dari browser Windows: `http://localhost:8917`


##  Struktur Folder

```
cloud-computing-pentest-lab-finalproject/
├── docker-compose.yml
├── Dockerfile
├── README.md
├── db/
│   └── init.sql
└── src/
    ├── config.php
    ├── header.php
    ├── footer.php
    ├── index.php
    ├── login.php
    ├── register.php
    ├── create.php
    ├── post.php
    ├── delete.php
    ├── logout.php
    ├── profile.php
    ├── edit_profile.php
    ├── users.php
    ├── search.php
    ├── tools.php
    ├── download.php
    ├── sys_health.php
    └── uploads/
```


##  Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Port bentrok | Edit `docker-compose.yml`, ganti port `8917` ke port lain |
| Container tidak jalan | Cek log: `docker logs blog-web` atau `docker logs blog-db` |
| Upload gagal | Jalankan fix permission di Langkah 8 |
| Cloudflare error | Pastikan container jalan dulu: `curl http://localhost:8917` |
| `docker: permission denied` | Jalankan `newgrp docker` atau logout & login ulang |
| Tailscale gagal konek | Minta auth key baru ke asisten lab |

---

*Praktikum Komputasi Awan — Teknik Informatika UIR*