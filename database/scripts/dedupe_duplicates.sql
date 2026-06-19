-- dedupe_duplicates.sql
-- MySQL script to dedupe siswa rows by nisn and merge related tables.
-- Review before running. Always backup your DB first!

DELIMITER $$

DROP PROCEDURE IF EXISTS dedupe_siswa_by_nisn$$
CREATE PROCEDURE dedupe_siswa_by_nisn()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_nisn VARCHAR(100);
    DECLARE v_keep INT;
    DECLARE v_ids TEXT;
    DECLARE v_cnt INT;
    DECLARE i INT;
    DECLARE v_id INT;

    -- temp table with duplicated nisn groups
    CREATE TEMPORARY TABLE IF NOT EXISTS dup_siswa AS
    SELECT nisn, MIN(id) AS keep_id, GROUP_CONCAT(id ORDER BY id) AS ids, COUNT(*) AS cnt
    FROM siswa
    WHERE nisn IS NOT NULL AND nisn <> ''
    GROUP BY nisn
    HAVING cnt > 1;

    DECLARE cur CURSOR FOR SELECT nisn, keep_id, ids FROM dup_siswa;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO v_nisn, v_keep, v_ids;
        IF done THEN
            LEAVE read_loop;
        END IF;

        SET v_cnt = 1 + (LENGTH(v_ids) - LENGTH(REPLACE(v_ids, ',', '')));
        SET i = 1;
        WHILE i <= v_cnt DO
            SET v_id = CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(v_ids, ',', i), ',', -1) AS UNSIGNED);
            IF v_id <> v_keep THEN
                -- nilai_mapel: remove conflicting entries where keep already has same mapel
                DELETE nm FROM nilai_mapel nm
                JOIN nilai_mapel keepnm ON keepnm.siswa_id = v_keep AND keepnm.mapel_id = nm.mapel_id
                WHERE nm.siswa_id = v_id;

                -- move remaining nilai_mapel to keep
                UPDATE nilai_mapel SET siswa_id = v_keep WHERE siswa_id = v_id;

                -- jawaban_kuesioner: remove conflicts where keep has same pertanyaan
                DELETE jk FROM jawaban_kuesioner jk
                JOIN jawaban_kuesioner keepjk ON keepjk.siswa_id = v_keep AND keepjk.pertanyaan_id = jk.pertanyaan_id
                WHERE jk.siswa_id = v_id;

                -- move remaining jawaban to keep
                UPDATE jawaban_kuesioner SET siswa_id = v_keep WHERE siswa_id = v_id;

                -- hasil_rekomendasi: remove conflicts where keep has same prodi
                DELETE hr FROM hasil_rekomendasi hr
                JOIN hasil_rekomendasi keephr ON keephr.siswa_id = v_keep AND keephr.prodi_id = hr.prodi_id
                WHERE hr.siswa_id = v_id;

                -- move remaining hasil_rekomendasi to keep
                UPDATE hasil_rekomendasi SET siswa_id = v_keep WHERE siswa_id = v_id;

                -- nilai_rapor: if keep has none, move; otherwise delete duplicate
                IF EXISTS (SELECT 1 FROM nilai_rapor WHERE siswa_id = v_keep) THEN
                    DELETE FROM nilai_rapor WHERE siswa_id = v_id;
                ELSE
                    UPDATE nilai_rapor SET siswa_id = v_keep WHERE siswa_id = v_id;
                END IF;

                -- finally delete duplicate siswa
                DELETE FROM siswa WHERE id = v_id;
            END IF;
            SET i = i + 1;
        END WHILE;
    END LOOP;

    CLOSE cur;

    DROP TEMPORARY TABLE IF EXISTS dup_siswa;
END$$

DELIMITER ;

-- Usage:
-- 1) Backup your database
-- 2) Run this script in MySQL client or via phpMyAdmin
-- 3) CALL dedupe_siswa_by_nisn();
-- 4) Verify results, then DROP PROCEDURE dedupe_siswa_by_nisn; if desired

-- Additional checks (optional):
-- SELECT nisn, COUNT(*) AS cnt FROM siswa WHERE nisn IS NOT NULL GROUP BY nisn HAVING cnt>1;

