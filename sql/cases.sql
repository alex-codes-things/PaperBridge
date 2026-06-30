CREATE TABLE IF NOT EXISTS cases (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,

    title VARCHAR(120) NOT NULL,
    category VARCHAR(80),
    status VARCHAR(50) NOT NULL DEFAULT 'New',
    reference_number VARCHAR(120),
    next_action TEXT,
    due_date DATE,
    notes TEXT,

    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);