-- ==============================================================================
-- TechVerse Production Database Seed Data
-- ==============================================================================
USE techverse;
-- 1. Topics Seed Data
INSERT INTO topics
    (
        name,
        slug,
        description
    )
VALUES
    (
        'Artificial Intelligence',
        'ai'                     ,
        'AI models, agents, research, and applications.'
    )
    ,
    (
        'Space',
        'space',
        'Spaceflight, satellites, astronomy, and the space industry.'
    )
    ,
    (
        'Startups',
        'startups',
        'Technology startups, founders, funding, and products.'
    )
    ,
    (
        'Cybersecurity',
        'cybersecurity',
        'Security research, privacy, vulnerabilities, and defense.'
    )
    ,
    (
        'Science',
        'science',
        'Scientific discoveries and emerging technologies.'
    )
    ,
    (
        'Gadgets',
        'gadgets',
        'Consumer hardware, devices, and computing products.'
    )
    ON DUPLICATE KEY
UPDATE
    name=VALUES(name);
-- 2. Default Administrator Account (admin@techverse.io / admin123)
INSERT INTO users
    (
        name         ,
        email        ,
        password_hash,
        role
    )
VALUES
    (
        'Admin Editor'                                                ,
        'admin@techverse.io'                                          ,
        '$2y$10$Om3IsfN0peOa..u8r4j8E.QWUWtuV0Ja7W9z.3J2EyBIjBf0xqmxu',
        'admin'
    )
    ON DUPLICATE KEY
UPDATE
    name=VALUES(name);
-- 3. Curated Initial Stories
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'AI Agents Are Moving From Chat to Action'
    ,
    'ai-agents-moving-from-chat-to-action'
    ,
    'The next generation of AI systems is increasingly designed to complete multi-step tasks rather than only answer questions.'
    ,
    'AI assistants are increasingly being designed around actions and workflows. Instead of stopping after generating text, an agent can plan a sequence of operations, use tools, inspect results, and continue until a task is complete.\n\nFor developers, this shift changes how applications are designed. The important questions are no longer limited to model quality; they also include permissions, state management, observability, error recovery, and human approval.\n\nThe result is a new class of software in which language models become one component inside a larger application architecture.'
    ,
    'Priya Sharma'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/tech-hero.svg'
    ,
    5
    ,
    NOW() - INTERVAL 2 HOUR
FROM
    topics t
WHERE
    t.slug = 'ai' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'India\'s Space Startups Enter a New Phase',
    'indias-space-startups-enter-new-phase',
    'Private companies are expanding beyond launch services
into
    satellites
    ,
    propulsion
    ,
    data
    ,
    and downstream applications.',
    'India\'s space ecosystem is broadening as private companies work across launch systems, spacecraft, propulsion, earth observation, and space-derived data products.\n\nThe expanding ecosystem also creates opportunities for engineers working at the intersection of embedded systems, communications, software, and aerospace.\n\nFor developers and analysts, the most interesting development may be the growing overlap between traditional aerospace engineering and software-defined systems.'
    ,
    'Arjun Rao'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/space.svg'
    ,
    4
    ,
    NOW() - INTERVAL 6 HOUR
FROM
    topics t
WHERE
    t.slug = 'space' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'What Makes a Modern Password Manager Secure?'
    ,
    'modern-password-manager-security'
    ,
    'Encryption is only one part of the security model. Key derivation, local processing, recovery, and implementation all matter.'
    ,
    'A modern password manager typically combines authenticated encryption with a carefully designed key derivation process.\n\nThe security boundary depends heavily on where plaintext data is processed. A client-side architecture can reduce the amount of sensitive information exposed to a server, but it does not automatically make an application secure.\n\nThreat modeling should account for credential theft, malicious updates, compromised dependencies, weak passwords, recovery mechanisms, and device compromise.'
    ,
    'Nikhil Menon'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/cybersecurity.svg'
    ,
    6
    ,
    NOW() - INTERVAL 1 DAY
FROM
    topics t
WHERE
    t.slug = 'cybersecurity' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'The Hardware Behind On-Device AI'
    ,
    'hardware-behind-on-device-ai'
    ,
    'Neural processing hardware is becoming a standard component in phones, laptops, and edge devices.'
    ,
    'On-device AI requires more than a capable CPU. Modern systems increasingly combine CPUs, GPUs, and dedicated neural processing hardware.\n\nRunning inference locally can reduce latency and network usage while improving privacy for some workloads. The trade-off is that models must fit within constraints around memory, power, thermal limits, and compute throughput.\n\nThis makes hardware-software co-design increasingly important for edge AI applications.'
    ,
    'Meera Iyer'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/gadgets.svg'
    ,
    5
    ,
    NOW() - INTERVAL 2 DAY
FROM
    topics t
WHERE
    t.slug = 'science' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'Five Trends Shaping Modern Engineering Projects'
    ,
    'five-trends-shaping-modern-engineering-projects'
    ,
    'From local-first applications to AI-assisted workflows, modern tech architectures are becoming more ambitious and resilient.'
    ,
    'Engineering teams increasingly combine multiple disciplines instead of demonstrating only a single framework.\n\nLocal-first applications, AI-assisted development, embedded systems, privacy-preserving architectures, and developer tooling are all useful directions for systems that aim to solve concrete problems.\n\nThe strongest systems often emerge from building the underlying system yourself and understanding its trade-offs rather than simply assembling a collection of libraries.'
    ,
    'TechVerse Editorial'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/startups.svg'
    ,
    4
    ,
    NOW() - INTERVAL 3 DAY
FROM
    topics t
WHERE
    t.slug = 'startups' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);
INSERT INTO articles
    (
        topic_id         ,
        title            ,
        slug             ,
        excerpt          ,
        content          ,
        author           ,
        source           ,
        image_url        ,
        read_time_minutes,
        published_at
    )
SELECT
    t.id
    ,
    'Quantum Computing: From Hype to Engineering'
    ,
    'quantum-computing-from-hype-to-engineering'
    ,
    'Quantum computing research is increasingly focused on the engineering problems required to build useful systems.'
    ,
    'Quantum computing involves a stack of difficult engineering problems, from qubit control and measurement to error correction and system integration.\n\nAs research progresses, discussions increasingly focus on measurable system properties rather than only theoretical demonstrations.\n\nFor software developers, quantum programming provides an interesting way to learn about circuits, measurement, noise, and hybrid classical-quantum workflows.'
    ,
    'Kavya Narayan'
    ,
    'TechVerse Desk'
    ,
    '/assets/images/science.svg'
    ,
    7
    ,
    NOW() - INTERVAL 4 DAY
FROM
    topics t
WHERE
    t.slug = 'science' ON DUPLICATE KEY
UPDATE
    title=VALUES(title);