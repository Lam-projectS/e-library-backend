// Database Diagram - Library Management System
// Generated from Laravel migrations & models
// Copy paste this code to https://dbdiagram.io

Table users {
  id bigint unsigned [pk, increment]
  name varchar(255) [not null]
  email varchar(255) [not null, unique]
  pustakawan_type varchar(255) [ref: - users.id, note: "santri | staff"]
  email_verified_at timestamp [null]
  password varchar(255) [not null]
  remember_token varchar(100) [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table books {
  id bigint unsigned [pk, increment]
  judul_buku varchar(255) [not null]
  isbn varchar(255) [not null, unique]
  penulis varchar(255) [not null]
  penerbit varchar(255) [not null]
  tahun_terbit year [not null]
  stok_buku integer [not null, default: 0]
  rak_lokasi varchar(255) [not null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table categories {
  id bigint unsigned [pk, increment]
  nama varchar(255) [not null]
  slug varchar(255) [not null, unique]
  deskripsi text [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table book_category {
  book_id bigint unsigned [not null, ref: > books.id]
  category_id bigint unsigned [not null, ref: > categories.id]

  indexes {
    (book_id, category_id) [pk]
  }
}

Table borrowings {
  id bigint unsigned [pk, increment]
  user_id bigint unsigned [not null, ref: > users.id]
  pustakawan_id bigint unsigned [null, ref: > users.id]
  jadwal_pengembalian date [not null]
  tanggal_pengembalian date [null]
  status enum_peminjaman [not null, default: "pending"]
  denda integer [not null, default: 0]
  denda_lunas boolean [not null, default: false]
  tanggal_pelunasan date [null]
  created_at timestamp [null]
  updated_at timestamp [null]
}

Table enum_peminjaman {
  pending varchar [note: "menunggu persetujuan"]
  dipinjam varchar [note: "sedang dipinjam"]
  dikembalikan varchar [note: "sudah dikembalikan"]
  ditolak varchar [note: "peminjaman ditolak"]
}

Table borrowing_items {
  id bigint unsigned [pk, increment]
  borrowing_id bigint unsigned [not null, ref: > borrowings.id]
  book_id bigint unsigned [not null, ref: > books.id]
  is_returned boolean [not null, default: false]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (borrowing_id, book_id) [unique]
  }
}

Table reviews {
  id bigint unsigned [pk, increment]
  user_id bigint unsigned [not null, ref: > users.id]
  book_id bigint unsigned [not null, ref: > books.id]
  rating tinyint unsigned [not null, note: "1-5"]
  ulasan text [null]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (user_id, book_id) [unique]
  }
}

Table favorites {
  id bigint unsigned [pk, increment]
  user_id bigint unsigned [not null, ref: > users.id]
  book_id bigint unsigned [not null, ref: > books.id]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (user_id, book_id) [unique]
  }
}

// ============================================================
// Spatie Permission Tables (RBAC)
// ============================================================

Table roles {
  id bigint unsigned [pk, increment]
  name varchar(255) [not null]
  guard_name varchar(255) [not null]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (name, guard_name) [unique]
  }
}

Table permissions {
  id bigint unsigned [pk, increment]
  name varchar(255) [not null]
  guard_name varchar(255) [not null]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (name, guard_name) [unique]
  }
}

Table model_has_roles {
  role_id bigint unsigned [not null, ref: > roles.id]
  model_type varchar(255) [not null]
  model_id bigint unsigned [not null]

  indexes {
    (role_id, model_id, model_type) [pk]
    (model_id, model_type)
  }
}

Table model_has_permissions {
  permission_id bigint unsigned [not null, ref: > permissions.id]
  model_type varchar(255) [not null]
  model_id bigint unsigned [not null]

  indexes {
    (permission_id, model_id, model_type) [pk]
    (model_id, model_type)
  }
}

Table role_has_permissions {
  permission_id bigint unsigned [not null, ref: > permissions.id]
  role_id bigint unsigned [not null, ref: > roles.id]

  indexes {
    (permission_id, role_id) [pk]
  }
}

// ============================================================
// Sanctum Personal Access Tokens
// ============================================================

Table personal_access_tokens {
  id bigint unsigned [pk, increment]
  tokenable_type varchar(255) [not null]
  tokenable_id bigint unsigned [not null]
  name varchar(255) [not null]
  token varchar(64) [not null, unique]
  abilities text [null]
  last_used_at timestamp [null]
  expires_at timestamp [null]
  created_at timestamp [null]
  updated_at timestamp [null]

  indexes {
    (tokenable_type, tokenable_id)
  }
}

// ============================================================
// Relationships Summary
// ============================================================

Ref: books.id < borrowing_items.book_id
Ref: users.id < borrowings.user_id
Ref: users.id < borrowings.pustakawan_id
Ref: users.id < reviews.user_id
Ref: users.id < favorites.user_id
Ref: users.id < personal_access_tokens.tokenable_id
