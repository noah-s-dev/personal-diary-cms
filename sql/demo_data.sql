-- Demo Data for Personal Diary CMS
-- This file contains sample diary entries to populate the database

USE personal_diary_cms;

-- Insert sample diary entries for the admin user
INSERT INTO diary_entries (user_id, title, content, entry_date, created_at, updated_at) VALUES
(1, 'Getting Started with My Digital Diary', 
'Today I decided to start using a digital diary to keep track of my thoughts, experiences, and memories. It feels like a fresh start - no more lost notebooks or forgotten entries. I can write from anywhere, organize my thoughts better, and even add images to my entries. Looking forward to building this habit!', 
'2025-08-12', NOW(), NOW()),

(1, 'Reflections on Personal Growth', 
'Been thinking a lot about personal development lately. Sometimes it feels like we get so caught up in daily routines that we forget to reflect on how far we''ve come. Today I took some time to appreciate the small wins - learning a new skill, maintaining healthy habits, and staying positive despite challenges. Growth isn''t always linear, but it''s definitely happening.', 
'2025-08-11', NOW(), NOW()),

(1, 'A Beautiful Morning Walk', 
'Woke up early today and decided to take a walk in the park. The morning air was crisp and refreshing. Saw several people jogging, families with kids playing, and even a couple doing yoga by the lake. It reminded me how important it is to start the day with movement and fresh air. Made me feel energized and ready to tackle the day ahead.', 
'2025-08-10', NOW(), NOW()),

(1, 'Learning Something New', 
'Started learning about web development today. It''s fascinating how websites work behind the scenes. HTML, CSS, JavaScript - it''s like learning a new language. The best part is seeing immediate results when you make changes. Even small victories like getting a button to work properly feel rewarding. Learning keeps the mind young and curious.', 
'2025-08-09', NOW(), NOW()),

(1, 'Gratitude Practice', 
'Today I practiced gratitude by writing down three things I''m thankful for: 1) My supportive family who always believes in me, 2) Good health that allows me to pursue my goals, 3) The opportunity to learn and grow every day. It''s amazing how focusing on what we have rather than what we lack can shift our entire perspective.', 
'2025-08-08', NOW(), NOW()),

(1, 'Creative Inspiration', 
'Found inspiration in the most unexpected place today - a coffee shop. The way people were working, chatting, and creating in that space sparked some ideas for my own projects. Sometimes stepping out of your usual environment can open up new possibilities. Creativity often comes from observation and being open to new experiences.', 
'2025-08-07', NOW(), NOW()),

(1, 'Overcoming a Challenge', 
'Faced a difficult situation at work today, but instead of getting overwhelmed, I took it step by step. Broke down the problem into smaller, manageable parts and tackled each one systematically. It reminded me that most challenges aren''t as insurmountable as they first appear. Patience and persistence go a long way.', 
'2025-08-06', NOW(), NOW()),

(1, 'Reconnecting with an Old Friend', 
'Got a message from an old friend today - someone I hadn''t talked to in years. We caught up on life, shared memories, and made plans to meet up soon. It''s amazing how some friendships can pick up right where they left off, even after long periods of time. True connections have a way of enduring.', 
'2025-08-05', NOW(), NOW()),

(1, 'Mindful Eating Experience', 
'Tried mindful eating today - really paying attention to the taste, texture, and experience of my meals. It''s incredible how much more enjoyable food becomes when you''re fully present. I noticed flavors I''d never appreciated before and felt more satisfied with smaller portions. Mindful living in all areas can be transformative.', 
'2025-08-04', NOW(), NOW()),

(1, 'Planning for the Future', 
'Spent time today planning some long-term goals. It''s easy to get caught up in daily tasks, but taking a step back to think about where you want to be in 1, 5, or 10 years is so important. Writing down these goals makes them feel more real and achievable. The journey of a thousand miles begins with a single step.', 
'2025-08-03', NOW(), NOW()),

(1, 'A Day of Rest and Reflection', 
'Sometimes the most productive thing you can do is nothing at all. Today I allowed myself to rest, reflect, and recharge. Read a book, listened to music, and just let my mind wander. It''s amazing how clarity often comes when we give ourselves permission to slow down and just be.', 
'2025-08-02', NOW(), NOW()),

(1, 'Small Acts of Kindness', 
'Held the door open for someone, smiled at strangers, and offered to help a colleague with their work. These small acts of kindness don''t take much effort but can make a big difference in someone''s day. It''s a reminder that we all have the power to make the world a little bit better, one interaction at a time.', 
'2025-08-01', NOW(), NOW()),

(1, 'Learning from Mistakes', 
'Made a mistake today, but instead of beating myself up about it, I chose to see it as a learning opportunity. Every error is a chance to grow and improve. The key is to acknowledge the mistake, understand what went wrong, and make a plan to do better next time. Growth mindset over fixed mindset.', 
'2025-07-31', NOW(), NOW()),

(1, 'Finding Joy in Simple Things', 
'Today I found joy in the simplest things - a good cup of coffee, the sound of rain on the window, a text message from a loved one. It''s easy to overlook these small moments of happiness when we''re focused on big goals and achievements. But these little joys are what make life beautiful day to day.', 
'2025-07-30', NOW(), NOW()),

(1, 'Setting Boundaries', 
'Learned an important lesson about setting boundaries today. Sometimes saying "no" is the most self-caring thing you can do. It''s not selfish to prioritize your own well-being and mental health. Healthy boundaries actually make relationships stronger because they''re built on mutual respect and understanding.', 
'2025-07-29', NOW(), NOW());

-- Display the inserted entries
SELECT 
    e.title,
    e.entry_date,
    LEFT(e.content, 100) as content_preview,
    e.created_at
FROM diary_entries e 
WHERE e.user_id = 1 
ORDER BY e.entry_date DESC;
