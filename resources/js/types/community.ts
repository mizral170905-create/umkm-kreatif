export type Category = {
    id: number;
    name: string;
    slug: string;
    icon: string;
    tagline: string | null;
    products_count?: number;
};

export type Seller = {
    id: number;
    name: string;
    slug: string;
    city: string;
    province: string;
    tagline: string;
    story: string;
    phone: string | null;
    instagram: string | null;
    is_verified: boolean;
    followers: number;
    joined_at: string | null;
    products_count?: number;
};

export type Product = {
    id: number;
    seller_id: number;
    category_id: number;
    name: string;
    slug: string;
    price: number;
    compare_price: number | null;
    unit: string;
    description: string;
    image: string;
    rating: string;
    reviews_count: number;
    sold_count: number;
    stock: number;
    is_featured: boolean;
    badge: string | null;
    created_at: string;
    seller: Seller;
    category: Category;
};

export type Idea = {
    id: number;
    user_id: number | null;
    title: string;
    slug: string;
    topic: string;
    excerpt: string;
    content: string;
    cover: string;
    author_name: string;
    author_role: string;
    read_minutes: number;
    likes: number;
    is_featured: boolean;
    published_at: string | null;
    created_at: string;
};

export type PaginatorLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginator<T> = {
    data: T[];
    links: PaginatorLink[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    per_page: number;
};

export type PlatformStats = {
    products: number;
    sellers: number;
    ideas: number;
    cities: number;
};
