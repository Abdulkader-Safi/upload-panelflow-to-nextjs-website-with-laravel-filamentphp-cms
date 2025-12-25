export interface Slideshow {
  id: number;
  name: string;
  slug: string;
}

export interface SlideshowDetail extends Slideshow {
  is_active: boolean;
  created_at: string;
  updated_at: string;
}
