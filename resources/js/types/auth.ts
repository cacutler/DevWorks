export type User = {
    id: number;
    first_name: string;
    middle_name: string;
    last_name: string;
    full_name: string;
    username: string;
    email: string;
    phone: string | null;
    role: 'client' | 'software developer' | 'admin';
    pay_rate: string | null;
    lower_pay_range: string | null;
    upper_pay_range: string | null;
    skills: string | null;
    goals: string | null;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
};
