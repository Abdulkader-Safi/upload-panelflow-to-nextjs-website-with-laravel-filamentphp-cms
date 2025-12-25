import type { Slideshow, SlideshowDetail } from '@/types/slideshow';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

export async function getAllSlideshows(): Promise<Slideshow[]> {
  const response = await fetch(`${API_URL}/slideshows`, {
    next: { revalidate: 60 },
  });

  if (!response.ok) {
    throw new Error('Failed to fetch slideshows');
  }

  return response.json();
}

export async function getSlideshow(slug: string): Promise<SlideshowDetail> {
  const response = await fetch(`${API_URL}/slideshows/${slug}`, {
    next: { revalidate: 60 },
  });

  if (!response.ok) {
    throw new Error('Failed to fetch slideshow');
  }

  return response.json();
}
