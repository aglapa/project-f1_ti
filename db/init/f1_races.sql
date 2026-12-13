SET NAMES utf8mb4;

create table if not exists f1_races (
    year int unsigned not null,
    round int unsigned not null,
    session varchar(3) not null,
    name varchar(100) not null,
    ses_name varchar(50) not null,
    date date null,
    time time null,
    time_shift time null,
    primary key (year, round, session)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

insert into f1_races (year, round, session, name, ses_name, date, time, time_shift) values
(2027, 0, 'T1', 'FORMULA 1 ARAMCO PRE-SEASON TESTING 2027', 'Testing Day 1', '2027-02-24', NULL,s NULL);