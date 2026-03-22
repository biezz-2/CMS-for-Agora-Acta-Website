// TypeScript type definitions for CMS SaaS

// Theme configuration
export interface ThemeConfig {
  primary: string;
  accent: string;
}

// Tenant/Settings
export interface TenantSettings {
  id: number;
  name: string;
  subdomain: string;
  logo_url: string | null;
  favicon_url: string | null;
  theme: ThemeConfig;
  ai_enabled: boolean;
  gemini_prompt: string | null;
}

// Hero Section
export interface HeroSection {
  id: number;
  title: string;
  subtitle: string | null;
  cta_text: string;
  cta_link: string;
  background_type: 'image' | 'video';
  background_url: string | null;
  video_url: string | null;
  is_active: boolean;
}

// Vision/Mission
export interface VisionMission {
  id: number;
  type: 'vision' | 'mission';
  content: string;
  sort_order: number;
}

// Organization Member (Kabinat)
export interface OrganizationMember {
  id: number;
  name: string;
  position: string;
  photo_url: string | null;
  quote: string | null;
  description: string | null;
  sort_order: number;
  is_leader: boolean;
}

// Program
export interface Program {
  id: number;
  title: string;
  description: string | null;
  icon: string | null;
  image_url: string | null;
  sort_order: number;
  is_active: boolean;
}

// Gallery Item
export interface GalleryItem {
  id: number;
  type: 'image' | 'video';
  title: string;
  file_url: string | null;
  video_url: string | null;
  embed_url: string | null;
  caption: string | null;
  sort_order: number;
}

// Globe Location
export interface GlobeLocation {
  id: number;
  name: string;
  lat: number;
  lng: number;
  description: string | null;
  is_active: boolean;
}

// FAQ
export interface Faq {
  id: number;
  question: string;
  answer: string;
  sort_order: number;
  is_active: boolean;
}

// Full CMS Data
export interface CMSData {
  settings: TenantSettings;
  hero: HeroSection | null;
  vision_missions: {
    vision: VisionMission[];
    missions: VisionMission[];
  };
  organization: OrganizationMember[];
  programs: Program[];
  gallery: GalleryItem[];
  globe_locations: GlobeLocation[];
  faqs: Faq[];
}

// API Response
export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  error?: string;
  errors?: Record<string, string[]>;
}

// AI Chat
export interface ChatMessage {
  role: 'user' | 'model';
  content: string;
}

// Navigation
export interface NavItem {
  label: string;
  href: string;
  icon?: string;
}
