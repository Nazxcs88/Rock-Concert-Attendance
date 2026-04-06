-- Create the main attendances table
CREATE TABLE rock_concert_attendances (
    ticket_id    INT AUTO_INCREMENT PRIMARY KEY, -- Unique ID for each ticket
    first_name   VARCHAR(255) NOT NULL,          -- Fan's first name
    last_name    VARCHAR(255) NOT NULL,          -- Fan's last name
    favorite_band VARCHAR(255) NOT NULL,         -- The band they came to see
    ticket_type  VARCHAR(50) NOT NULL,           -- General, VIP, VIP Platinum, etc.
    concert_date DATE NOT NULL,                  -- Date of the concert
    time_entered TIME NOT NULL                   -- Time the fan entered the venue
);

-- ============================================================
-- Sample Records (10 fans)
-- ============================================================
INSERT INTO rock_concert_attendances 
    (first_name, last_name, favorite_band, ticket_type, concert_date, time_entered)
VALUES
    ('James',   'Rivera',   'Green Day',      'General',     '2026-07-15', '18:00:00'),
    ('Sofia',   'Cruz',     'Nirvana',        'VIP',         '2026-07-15', '17:30:00'),
    ('Marcus',  'Lee',      'Arctic Monkeys', 'General',     '2026-07-15', '18:15:00'),
    ('Anika',   'Santos',   'Foo Fighters',   'VIP Platinum','2026-07-15', '17:00:00'),
    ('Derek',   'Tan',      'Weezer',    	  'General',     '2026-07-15', '18:45:00'),
    ('Camille', 'Reyes',    'Weezer',         'VIP',         '2026-07-15', '17:20:00'),
    ('Paolo',   'Gomez',    'Green Day',      'General',     '2026-07-15', '19:00:00'),
    ('Hana',    'Kimura',   'Arctic Monkeys', 'VIP Platinum','2026-07-15', '16:50:00'),
    ('Luke',    'Mendoza',  'Nirvana',        'General',     '2026-07-15', '18:30:00'),
    ('Trisha',  'Villanueva','Foo Fighters',  'VIP',         '2026-07-15', '17:45:00');