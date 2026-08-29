
-- 建立資料庫
CREATE DATABASE IF NOT EXISTS club_evaluation DEFAULT CHARSET=utf8mb4;
USE club_evaluation;

-- 建立 clubs 資料表
CREATE TABLE IF NOT EXISTS clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_no VARCHAR(10) NOT NULL,
    name VARCHAR(100) NOT NULL,
    leader_name VARCHAR(50) NOT NULL,
    class_name VARCHAR(50) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 建立 evaluations 評分資料表
CREATE TABLE IF NOT EXISTS evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evaluator_club_id INT NOT NULL,
    target_club_id INT NOT NULL,
    org INT, plan INT, data INT,
    host INT, join_act INT, finance INT,
    service INT, legacy INT,
    total_score INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (evaluator_club_id, target_club_id)
);

-- 匯入 37 個社團資料
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('102', '童軍社', '吳絃綺', '高二一', 'club102', '$2b$12$p/CAhJFE.m06fuMsqbHxyuB6jj0wGtnph8DVdrXlqwoc97ZzYW5Kq');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('103', '慈幼社', '陳宜媗', '國二五', 'club103', '$2b$12$fUVWNxEn5K3/4swQaKMFpOiHimhJzzuwYmKc6OO0eMQsY4fBixoDa');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('104', '動物保護社', '邱婕綺', '國二三', 'club104', '$2b$12$OvbzXF06mkrXkxfYJZp91OKB.FE9EqWTWh6hDYauTjCumfuqLeFwG');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('105', '親善大使社', '羅品筑', '國二四', 'club105', '$2b$12$YwfzV0g.SMzPDy4mOdPTQOHmT77vu9aGS/Ilj1XWMLKjNuZYb5Sly');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('106', '國際交流社', '李妍儒', '國二二', 'club106', '$2b$12$.6gVZrlvGLvKar0FbrAa8.MhsixX9rXrMfQJQ1dmV8gHgSck0pUHu');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('201', '壢青社', '林宜臻', '高二一', 'club201', '$2b$12$TxeHjmS.AGGIJlc98SF.Buen2femHqePsITnowVnYMkqU6KRn1ZpO');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('202', '壢戀東瀛社', '李宗益', '高二四', 'club202', '$2b$12$.mkXeZTGu6MDKrEnYYNPj.5ystGHPYavN3IHKWeQaKM3rdeuAhWNa');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('203', '桌遊社', '徐安妍', '資二三', 'club203', '$2b$12$JvdJ3icI.dIIh1Mwi3tRE.og7DNDSAmqw17gPfgKsCt8wUMEiSwx2');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('204', '悅讀社', '李和蓁', '高二三', 'club204', '$2b$12$K6vLlRcqUq0az1G0Wge4n.69GI/a/pmCLRY6vpOhJUk7C/pf.Pw5K');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('205', '壢鋒辯論社', '盧德維', '國二二', 'club205', '$2b$12$Nod5Wj6qxGM5g5yzmg2rBOgx4eYTVIowFmRtXMeSpxBU00dBxmjcS');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('207', '韓國文化研究社', '邱子庭', '商二一', 'club207', '$2b$12$bxNb3q/EgvCtpE9lySJYzeYCKCNXaMiHMZC2Lu1wLgvk1fjva0W6K');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('301', '樂旗社', '江家綾', '商二二', 'club301', '$2b$12$6cCCCopy6oGV6wpJy3wazORCj5NxNl3RZpt6llM8bPvIknR7f4FdG');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('302', '國樂社', '張云馨', '高二三', 'club302', '$2b$12$zUD.HS38ikaXfknEapdaE.sb2tCDEX.0KmBJO5sUcjkf.tvrRnyui');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('303', '合唱團', '鄭喬方', '資二三', 'club303', '$2b$12$nIH6BZATVEHUoLbk/Okotuan0BXpMgd0fyWL.wGHfLp4U13.4wpJi');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('304', '飛弦吉他社', '楊宗翰', '商二三', 'club304', '$2b$12$bo8d696d9DP67AIc.BQRIOBz1e09oQHMA.WayaYsrwbOqzvnb/c/W');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('305', '熱音社', '范宸浩', '資二一', 'club305', '$2b$12$MOhu3Aec/8ufW89skxdyz.XJQ1fbRh6C2duy0idd5hVaeQ3DEs/xW');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('306', '流行K歌社', '黃妤溱', '國二五', 'club306', '$2b$12$lch71SRhmrFCKzSzTBznYunq5CB3x3fs/BreEFPCzkqUEO162aSzG');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('402', '羽球社', '曾彥銨', '高二三', 'club402', '$2b$12$ZFAb/oyqMX00h/UFrni4Ie9A/gTRoxxOIp.RLJff/u08jLfEEAqhi');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('403', '桌球社', '劉睿哲', '高二一', 'club403', '$2b$12$EAmARQBIUxCcfaatPO7Lc.k/9Y0cgSOnpECHHHGpqf1v0K5njjk5i');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('405', '排球社', '吳彥鋐', '高二三', 'club405', '$2b$12$D0io/LAYaOghH9/2HszEGubj9kpCX5Szr.A/Y56c6pvvUTyYlwDjS');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('406', '游泳社', '莊峻皓', '高二四', 'club406', '$2b$12$s0gnUfU.yDfY17lCjn7A3ebweUFvUGvDy1kK7djbsoQdpvS4pACvK');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('407', '女籃社', '鍾沁芸', '國二二', 'club407', '$2b$12$WxE1i/HhIH/JLFMFJVkaxe4/sFjntcrqTv/LMBNla3/wlHkBHk3M6');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('408', '飛盤社', '陳廷嘉', '商二三', 'club408', '$2b$12$4HU0hUj5UP6QioNMUi8CQeZKqEbUNA0o67iv7sUHZHCUvyDR7edLu');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('409', '男籃社', '王榮宇', '商二二', 'club409', '$2b$12$QX0JM1h9.4SgCenUPevCt.x/fPwcIMzCtLeBwMUQLdZQ1x6YJuiTS');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('501', '街舞社', '吳昇祐', '資二一', 'club501', '$2b$12$v2zPWldZIqy6ckR6bRGeEeWAbBxQojUVVzYcxCcRhvw7u/lnvft4e');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('502', '勁舞社', '石莉嫻', '高二三', 'club502', '$2b$12$79fxR7wugvMFbTFTRCad1.j7uAus/UZiJedwp0nOxvLMGIG012iHi');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('601', '團團轉康輔社', '黃寗喬', '商二四', 'club601', '$2b$12$JAog7m1tcq9RjYL6jVCBCuqeiH.6UgeztieyzgrBSlfrpZY0XJ9By');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('603', '電影欣賞社', '林依蓁', '國二一', 'club603', '$2b$12$ECQ6qVp8jjGqM1mIXltw9OQ3pIxg.Jb96dH7PL4V4eRIODZ2j8eGm');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('604', '巧藝社', '劉宜臻', '商二二', 'club604', '$2b$12$Avu.7npIvkGlkCpib0Gb0efPbfoDXe75IWs7O02.gXeUXKRmcv0xW');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('605', '時尚造型社', '黃怡荃', '高二四', 'club605', '$2b$12$PLW3byaTt1kMJC1R8AYwvObKRWyM7KiXxxvjkU1aC1PKuhcueRsHO');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('606', '魔術社', '馬青煒', '資二二', 'club606', '$2b$12$3hin/AHkQlFUBfarVHTwfuhyUHBhoGK4FAw.4LNL2XLHHBXg636ym');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('607', '二次元研究社', '陳沁妤', '國二五', 'club607', '$2b$12$CA6nCmxRrpXPKdDr3BPUw.0FxykwU..TTHlw7vIPKn0JsOnIsEiYm');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('608', '攝影社', '林佳鈺', '資二三', 'club608', '$2b$12$OZkLIH9aa5lMGsA7vk14OOPnhj36xkx0m3EiJmMwv8UXKqoSIXPN2');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('609', '壢商狂塗社', '鄧菁菁', '資二一', 'club609', '$2b$12$O1veONKO1Q8BYEFibeu8zuiGEob6n4hmMUwRwUasNIgznHq/8aHIq');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('610', '戲劇社', '蕭楷倫', '商二三', 'club610', '$2b$12$jwpMVuOBFF.BN7BJxgIFNOQDzHojjioN.mP4suITJOo6852v5g3nG');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('611', '烘焙社', '吳芸安', '商二二', 'club611', '$2b$12$md9ANkjdUK71wjC4OfOon.abmSi4XB8w4ruCBE//DOZYAZr6BDLLO');
INSERT INTO clubs (club_no, name, leader_name, class_name, username, password) VALUES ('612', '滑板社', '李家宇', '國二三', 'club612', '$2b$12$B.qX63GFocpeYXjNytCCHuJODUSiRzVYZOGUcNrf2fXgh6j2qavYa');
