# Sistem Role dan Permission

Aplikasi Project Management menggunakan sistem role dan permission dari Spatie Laravel Permission.

## Roles yang Tersedia

### 1. **Owner**
- **Permissions**: Semua permissions (full access)
- **Dapat**: Membuat, mengedit, menghapus projects, tasks, organizations, dan users
- **Digunakan untuk**: Administrator utama atau pemilik organisasi

### 2. **Admin**
- **Permissions**: Hampir semua permissions kecuali delete organizations dan delete users
- **Dapat**: Mengelola projects, tasks, dan sebagian besar fitur organisasi
- **Digunakan untuk**: Administrator organisasi

### 3. **Manager**
- **Permissions**: Membuat dan mengelola projects, tasks
- **Dapat**: Membuat projects, mengelola tasks, melihat users
- **Digunakan untuk**: Project manager atau team lead

### 4. **Member**
- **Permissions**: Terbatas - hanya view projects dan manage tasks sendiri
- **Dapat**: Melihat projects, membuat dan mengedit tasks yang ditugaskan
- **Digunakan untuk**: Anggota tim biasa

## Cara Login

### User yang Sudah Dibuat:

1. **Admin User** (Owner)
   - Email: `admin@projectmanagement.com`
   - Password: `password`
   - Role: Owner
   - Dapat membuat project

2. **Regular User** (Manager)
   - Email: `user@projectmanagement.com`
   - Password: `password`
   - Role: Manager
   - Dapat membuat project

3. **User Lama** (jika ada)
   - Email: `admin@softui.com`
   - Password: `1212`
   - Role: Owner (sudah di-assign)

## Commands yang Tersedia

### 1. Assign Role ke User
```bash
php artisan user:assign-role {email} {role} {tenant?}
```

Contoh:
```bash
php artisan user:assign-role user@example.com manager
php artisan user:assign-role user@example.com owner default-org
```

### 2. Setup Roles untuk Semua User
```bash
php artisan setup:user-roles
```

### 3. Reset Database dan Seed
```bash
php artisan migrate:fresh --seed
```

## Troubleshooting

### Error 403 "This action is unauthorized"
- **Penyebab**: User tidak memiliki role atau permission yang diperlukan
- **Solusi**: 
  1. Login dengan user yang memiliki role yang tepat
  2. Atau assign role ke user yang sedang login:
     ```bash
     php artisan user:assign-role {email} manager
     ```

### User Tidak Bisa Membuat Project
- **Penyebab**: User tidak memiliki role 'owner', 'admin', atau 'manager'
- **Solusi**: Assign role yang tepat ke user

### User Tidak Memiliki Tenant
- **Penyebab**: User tidak terdaftar di tenant/organization
- **Solusi**: Jalankan command setup atau assign user ke tenant

## Policy yang Digunakan

- **ProjectPolicy**: Mengatur akses ke projects
- **TaskPolicy**: Mengatur akses ke tasks  
- **TenantPolicy**: Mengatur akses ke organizations

## Permission yang Tersedia

- `view projects`, `create projects`, `edit projects`, `delete projects`, `manage project members`
- `view tasks`, `create tasks`, `edit tasks`, `delete tasks`, `assign tasks`
- `view organizations`, `create organizations`, `edit organizations`, `delete organizations`, `manage organization members`
- `view users`, `create users`, `edit users`, `delete users`
