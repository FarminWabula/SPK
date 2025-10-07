/*
  # SPK MOORA - Database Schema

  1. Tables Created
    - `users` - Tabel untuk menyimpan data pengguna (Admin, Guru BK, Siswa)
      - `id` (uuid, primary key)
      - `username` (varchar, unique)
      - `password` (varchar)
      - `role` (varchar: admin, guru_bk, siswa)
      - `nama_lengkap` (varchar)
      - `email` (varchar, unique)
      - `created_at` (timestamp)
      - `updated_at` (timestamp)
    
    - `siswa` - Tabel untuk menyimpan data siswa
      - `id` (uuid, primary key)
      - `user_id` (uuid, foreign key ke users)
      - `nisn` (varchar, unique)
      - `nama` (varchar)
      - `kelas` (varchar)
      - `jenis_kelamin` (varchar: L/P)
      - `tanggal_lahir` (date)
      - `alamat` (text)
      - `created_at` (timestamp)
      - `updated_at` (timestamp)
    
    - `kriteria` - Tabel untuk menyimpan kriteria penilaian
      - `id` (uuid, primary key)
      - `kode` (varchar, unique: C1, C2, C3, dst)
      - `nama` (varchar)
      - `bobot` (decimal)
      - `tipe` (varchar: benefit/cost)
      - `keterangan` (text)
      - `created_at` (timestamp)
      - `updated_at` (timestamp)
    
    - `penilaian` - Tabel untuk menyimpan nilai siswa per kriteria
      - `id` (uuid, primary key)
      - `siswa_id` (uuid, foreign key ke siswa)
      - `kriteria_id` (uuid, foreign key ke kriteria)
      - `nilai` (decimal)
      - `guru_id` (uuid, foreign key ke users)
      - `created_at` (timestamp)
      - `updated_at` (timestamp)
    
    - `hasil_moora` - Tabel untuk menyimpan hasil perhitungan MOORA
      - `id` (uuid, primary key)
      - `siswa_id` (uuid, foreign key ke siswa)
      - `nilai_normalisasi` (jsonb)
      - `nilai_optimasi` (decimal)
      - `ranking` (integer)
      - `rekomendasi` (varchar: IPA/IPS)
      - `periode` (varchar)
      - `created_at` (timestamp)
      - `updated_at` (timestamp)
  
  2. Security
    - Enable RLS on all tables
    - Add policies for authenticated users based on role
*/

CREATE TABLE IF NOT EXISTS users (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  username varchar(50) UNIQUE NOT NULL,
  password varchar(255) NOT NULL,
  role varchar(20) NOT NULL CHECK (role IN ('admin', 'guru_bk', 'siswa')),
  nama_lengkap varchar(100) NOT NULL,
  email varchar(100) UNIQUE NOT NULL,
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now()
);

CREATE TABLE IF NOT EXISTS siswa (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id uuid REFERENCES users(id) ON DELETE CASCADE,
  nisn varchar(20) UNIQUE NOT NULL,
  nama varchar(100) NOT NULL,
  kelas varchar(20) NOT NULL,
  jenis_kelamin varchar(1) NOT NULL CHECK (jenis_kelamin IN ('L', 'P')),
  tanggal_lahir date NOT NULL,
  alamat text DEFAULT '',
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now()
);

CREATE TABLE IF NOT EXISTS kriteria (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  kode varchar(10) UNIQUE NOT NULL,
  nama varchar(100) NOT NULL,
  bobot decimal(5,2) NOT NULL,
  tipe varchar(10) NOT NULL CHECK (tipe IN ('benefit', 'cost')),
  keterangan text DEFAULT '',
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now()
);

CREATE TABLE IF NOT EXISTS penilaian (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  siswa_id uuid NOT NULL REFERENCES siswa(id) ON DELETE CASCADE,
  kriteria_id uuid NOT NULL REFERENCES kriteria(id) ON DELETE CASCADE,
  nilai decimal(5,2) NOT NULL,
  guru_id uuid NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now(),
  UNIQUE(siswa_id, kriteria_id)
);

CREATE TABLE IF NOT EXISTS hasil_moora (
  id uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  siswa_id uuid NOT NULL REFERENCES siswa(id) ON DELETE CASCADE,
  nilai_normalisasi jsonb NOT NULL DEFAULT '{}',
  nilai_optimasi decimal(10,6) NOT NULL,
  ranking integer NOT NULL,
  rekomendasi varchar(10) NOT NULL CHECK (rekomendasi IN ('IPA', 'IPS')),
  periode varchar(20) NOT NULL,
  created_at timestamptz DEFAULT now(),
  updated_at timestamptz DEFAULT now()
);

ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE siswa ENABLE ROW LEVEL SECURITY;
ALTER TABLE kriteria ENABLE ROW LEVEL SECURITY;
ALTER TABLE penilaian ENABLE ROW LEVEL SECURITY;
ALTER TABLE hasil_moora ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Admin can do everything on users"
  ON users FOR ALL
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role = 'admin'
    )
  );

CREATE POLICY "Users can view their own data"
  ON users FOR SELECT
  TO authenticated
  USING (auth.uid() = id);

CREATE POLICY "Users can update their own data"
  ON users FOR UPDATE
  TO authenticated
  USING (auth.uid() = id)
  WITH CHECK (auth.uid() = id);

CREATE POLICY "Admin and Guru BK can view all siswa"
  ON siswa FOR SELECT
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
    OR
    EXISTS (
      SELECT 1 FROM siswa s
      WHERE s.user_id = auth.uid() AND s.id = siswa.id
    )
  );

CREATE POLICY "Admin can manage siswa"
  ON siswa FOR ALL
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role = 'admin'
    )
  );

CREATE POLICY "Everyone can view kriteria"
  ON kriteria FOR SELECT
  TO authenticated
  USING (true);

CREATE POLICY "Admin can manage kriteria"
  ON kriteria FOR ALL
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role = 'admin'
    )
  );

CREATE POLICY "Guru BK can view all penilaian"
  ON penilaian FOR SELECT
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
    OR
    EXISTS (
      SELECT 1 FROM siswa s
      WHERE s.user_id = auth.uid() AND s.id = penilaian.siswa_id
    )
  );

CREATE POLICY "Guru BK can insert penilaian"
  ON penilaian FOR INSERT
  TO authenticated
  WITH CHECK (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
  );

CREATE POLICY "Guru BK can update penilaian"
  ON penilaian FOR UPDATE
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
  )
  WITH CHECK (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
  );

CREATE POLICY "Admin and Guru BK can delete penilaian"
  ON penilaian FOR DELETE
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
  );

CREATE POLICY "Everyone can view hasil_moora"
  ON hasil_moora FOR SELECT
  TO authenticated
  USING (true);

CREATE POLICY "Guru BK and Admin can manage hasil_moora"
  ON hasil_moora FOR ALL
  TO authenticated
  USING (
    EXISTS (
      SELECT 1 FROM users u 
      WHERE u.id = auth.uid() AND u.role IN ('admin', 'guru_bk')
    )
  );

INSERT INTO users (username, password, role, nama_lengkap, email)
VALUES 
  ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator', 'admin@spkmoora.com'),
  ('guru_bk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru_bk', 'Guru BK', 'gurubk@spkmoora.com')
ON CONFLICT (username) DO NOTHING;

INSERT INTO kriteria (kode, nama, bobot, tipe, keterangan)
VALUES
  ('C1', 'Nilai Rata-rata Rapor', 0.25, 'benefit', 'Nilai rata-rata rapor semester terakhir'),
  ('C2', 'Nilai Matematika', 0.20, 'benefit', 'Nilai matematika semester terakhir'),
  ('C3', 'Nilai IPA/Biologi', 0.20, 'benefit', 'Nilai IPA atau Biologi semester terakhir'),
  ('C4', 'Minat Siswa', 0.15, 'benefit', 'Penilaian minat siswa (skala 1-100)'),
  ('C5', 'Kehadiran', 0.20, 'benefit', 'Persentase kehadiran siswa')
ON CONFLICT (kode) DO NOTHING;