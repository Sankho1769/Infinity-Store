CREATE DATABASE IF NOT EXISTS event_management_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_management_db;

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_registration_event
      FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_event_email (event_id, email)
);

CREATE TABLE IF NOT EXISTS event_details (
    event_id INT PRIMARY KEY,
    overview TEXT NOT NULL,
    program TEXT NOT NULL,
    bring_along VARCHAR(255) NOT NULL,
    CONSTRAINT fk_event_details_event
      FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO events (title, description, event_date, event_time, venue)
SELECT seed.title, seed.description, seed.event_date, seed.event_time, seed.venue
FROM (
    SELECT 'Annual Cultural Fest' AS title, 'A day of music, dance, performances and student activities.' AS description, '2027-02-15' AS event_date, '10:00:00' AS event_time, 'College Auditorium' AS venue
    UNION ALL SELECT 'Web Development Workshop', 'A beginner-friendly workshop on HTML, CSS, PHP and MySQL.', '2027-03-05', '11:00:00', 'Computer Lab 2'
    UNION ALL SELECT 'Inter-College Sports Meet', 'A sports meet featuring indoor and outdoor games.', '2027-03-20', '09:00:00', 'College Sports Ground'
    UNION ALL SELECT 'Campus Photography Walk', 'Take a guided photo walk around campus, learn composition basics, and share your favorite frames in a relaxed student showcase.', '2027-02-22', '08:30:00', 'Campus Botanical Garden'
    UNION ALL SELECT 'Tech Startup Idea Lab', 'Work in small teams to shape a useful campus-focused idea, build a simple pitch, and get feedback from student mentors.', '2027-03-12', '10:30:00', 'Innovation Lab'
    UNION ALL SELECT 'Poetry & Open Mic', 'An easygoing afternoon for spoken word, poetry, acoustic sets, and short performances from the BGC community.', '2027-03-18', '16:00:00', 'Campus Amphitheatre'
    UNION ALL SELECT 'Student Film Night', 'Settle in for a curated screening of student films followed by a short conversation with the filmmakers.', '2027-03-27', '17:30:00', 'College Auditorium'
    UNION ALL SELECT 'Sustainability Garden Workshop', 'Learn practical ways to grow herbs, reuse everyday materials, and make shared campus spaces a little greener.', '2027-04-06', '11:00:00', 'Seminar Hall'
    UNION ALL SELECT 'Spring Sports Carnival', 'Bring a team or join one on the day for friendly track, field, and court games across campus.', '2027-04-18', '09:00:00', 'College Sports Ground'
) AS seed
WHERE NOT EXISTS (
    SELECT 1
    FROM events existing
    WHERE existing.title = seed.title AND existing.event_date = seed.event_date
);

INSERT INTO event_details (event_id, overview, program, bring_along)
SELECT e.id, seed.overview, seed.program, seed.bring_along
FROM (
    SELECT 'Annual Cultural Fest' AS title, '2027-02-15' AS event_date,
      'Spend the day moving between student performances, music, dance, and campus activities. The fest is designed as a shared campus celebration, with plenty of room to meet performers and discover what student groups have been creating.' AS overview,
      CONCAT('Opening welcome and campus announcements', CHAR(10), 'Student music and dance performances', CHAR(10), 'Activity stalls and community meet-ups', CHAR(10), 'Closing showcase and group photos') AS program,
      'Campus ID, a water bottle, and an open afternoon for performances.' AS bring_along
    UNION ALL SELECT 'Web Development Workshop', '2027-03-05',
      'A practical, beginner-friendly session that takes a small web page from its first structure to a working interactive feature. Follow along with guided examples, ask questions as you build, and leave with a simple project to keep exploring.' ,
      CONCAT('Meet the tools and set up a first page', CHAR(10), 'Shape content with HTML and style it with CSS', CHAR(10), 'Connect a small form using PHP and MySQL', CHAR(10), 'Show-and-tell, troubleshooting, and Q&A'),
      'A laptop with a modern browser. The session is suitable for beginners.'
    UNION ALL SELECT 'Inter-College Sports Meet', '2027-03-20',
      'A day of friendly competition bringing campus teams together for indoor and outdoor games. Participants can register with a team or join the on-the-day activities, cheer on classmates, and take part in the closing celebrations.' ,
      CONCAT('Team check-in and fixture briefing', CHAR(10), 'Group warm-up and opening games', CHAR(10), 'Indoor and outdoor match rounds', CHAR(10), 'Friendly finals and team photos'),
      'Comfortable sportswear, a filled water bottle, and your team details if joining as a group.'
    UNION ALL SELECT 'Campus Photography Walk', '2027-02-22',
      'Explore familiar campus corners with a fresh eye during a relaxed guided photo walk. A host will share approachable tips on framing, light, and composition; the group will finish by sharing a few favorite shots and stories behind them.' ,
      CONCAT('Meet at the Botanical Garden entrance', CHAR(10), 'Quick framing and natural-light tips', CHAR(10), 'Guided photo walk through campus', CHAR(10), 'Favorite-frame sharing and a group photo'),
      'A phone or camera with a charged battery, plus comfortable walking shoes.'
    UNION ALL SELECT 'Tech Startup Idea Lab', '2027-03-12',
      'Turn a campus-sized problem into a clear idea in a collaborative, low-pressure lab. Small teams will map who they want to help, sketch a possible solution, and practice explaining it before receiving constructive feedback from student mentors.' ,
      CONCAT('Choose a problem worth solving', CHAR(10), 'Map the people and needs behind it', CHAR(10), 'Sketch a simple solution and value proposition', CHAR(10), 'Share a short pitch and get mentor feedback'),
      'A notebook or laptop and one campus problem you would like to improve.'
    UNION ALL SELECT 'Poetry & Open Mic', '2027-03-18',
      'An easygoing afternoon for spoken word, poetry, acoustic music, and short performances from the BGC community. Come to perform or simply listen; the open-mic format keeps the room welcoming for first-time performers and familiar faces alike.' ,
      CONCAT('Doors open and performer sign-up', CHAR(10), 'Short poetry and spoken-word sets', CHAR(10), 'Acoustic performances and open-mic turns', CHAR(10), 'A relaxed audience meet-up after the show'),
      'A piece or song if you want to perform; listeners are welcome to come as they are.'
    UNION ALL SELECT 'Student Film Night', '2027-03-27',
      'Settle in for a curated screening of student films made across the campus community. After the films, stay for a friendly conversation with the filmmakers about their ideas, creative choices, and how the projects came together.' ,
      CONCAT('Auditorium doors and seating', CHAR(10), 'Introduction to the student film programme', CHAR(10), 'Curated screening of student work', CHAR(10), 'Filmmaker conversation and audience questions'),
      'Your campus ID and a little time to stay for the post-screening conversation.'
    UNION ALL SELECT 'Sustainability Garden Workshop', '2027-04-06',
      'Get hands-on with small, practical ways to make shared spaces greener. Learn the basics of planting herbs, reusing everyday containers, and caring for a starter garden, then leave with a simple plan to try at home or on campus.' ,
      CONCAT('Explore the starter garden and materials', CHAR(10), 'Learn simple soil, seed, and herb-care basics', CHAR(10), 'Plant a small container garden', CHAR(10), 'Share low-waste care tips and next steps'),
      'Clothes that can handle a little soil; reusable containers are welcome.'
    UNION ALL SELECT 'Spring Sports Carnival', '2027-04-18',
      'A lively campus day for friendly track, field, and court games. Bring a team or join activities on arrival, move between event areas at your own pace, and finish the day with classmates and a campus-wide celebration.' ,
      CONCAT('Participant check-in and activity briefing', CHAR(10), 'Warm-up and opening track events', CHAR(10), 'Field and court games throughout the day', CHAR(10), 'Friendly finals and closing celebration'),
      'Comfortable sportswear, sunscreen, and a refillable water bottle.'
) AS seed
JOIN events e ON e.title = seed.title AND e.event_date = seed.event_date
ON DUPLICATE KEY UPDATE
    overview = VALUES(overview),
    program = VALUES(program),
    bring_along = VALUES(bring_along);
