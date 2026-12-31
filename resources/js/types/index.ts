export type ServiceItem = {
    key: string;
    name: string;
    tagline: string;
    description: string;
};

export type Service = {
    slug: string;
    name: string;
    tagline: string;
    summary: string;
    highlights: string[];
    items: ServiceItem[];
};

export type ServiceLink = Pick<Service, 'slug' | 'name'>;

export type HomeService = Pick<Service, 'slug' | 'name' | 'highlights'>;

export type ProjectService = {
    key: string;
    name: string;
    service: string;
};

export type Project = {
    slug: string;
    client: string;
    headline: string;
    summary: string;
    story: string[];
    services: ProjectService[];
};

export type ProjectSummary = Omit<Project, 'story'>;

export type Product = {
    key: string;
    name: string;
    title: string;
    service: string;
};

export type TeamMember = {
    slug: string;
    name: string;
    role: string;
};

export type Vacancy = {
    title: string;
    description: string;
    service: string;
};
