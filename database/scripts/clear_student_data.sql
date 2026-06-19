-- clear_student_data.sql
-- Deletes all student-related records while preserving admin tables and configuration.
-- Run this only if you want to wipe all free-user student data.

DELETE FROM siswa;

-- If you want to verify the deletion, run:
-- SELECT COUNT(*) FROM siswa;
-- SELECT COUNT(*) FROM nilai_rapor;
-- SELECT COUNT(*) FROM nilai_mapel;
-- SELECT COUNT(*) FROM jawaban_kuesioner;
-- SELECT COUNT(*) FROM hasil_rekomendasi;
