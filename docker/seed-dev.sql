-- Development-only seed: an admin account so you can log in right away.
--   Username: admin
--   Password: admin123
-- Runs once, after database/database.sql, when the local database is first created.
-- Never use this account or password on a real server.
INSERT INTO `users`
    (`id`, `username`, `password`, `USER_PERMISSIONS`, `isSuperModerator`, `accountcode`, `age`, `GOLDBUX`, `tix`)
VALUES
    (1, 'admin', '$2y$10$4BjtixAg6G1InN0tL0cbTuHmHNJ4/421lRA9SEya384KQFAvXYWVu', 'Administrator', 'None', 'devaccountcode0001', 18, 1000, 1000);
