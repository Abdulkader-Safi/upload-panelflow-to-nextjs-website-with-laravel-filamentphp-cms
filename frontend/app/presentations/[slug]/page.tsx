import { notFound } from 'next/navigation';
import Link from 'next/link';
import { getSlideshow } from '@/lib/api/slideshows';
import { SlideshowContainer } from '@/components/slideshow';

interface PresentationPageProps {
  params: Promise<{ slug: string }>;
}

export async function generateMetadata({ params }: PresentationPageProps) {
  const { slug } = await params;

  try {
    const slideshow = await getSlideshow(slug);
    return {
      title: slideshow.name,
      description: `View the ${slideshow.name} presentation`,
    };
  } catch {
    return {
      title: 'Presentation Not Found',
    };
  }
}

export default async function PresentationPage({ params }: PresentationPageProps) {
  const { slug } = await params;

  let slideshow;
  try {
    slideshow = await getSlideshow(slug);
  } catch {
    notFound();
  }

  return (
    <div className="min-h-screen bg-gray-900">
      {/* Header */}
      <header className="bg-gray-800 border-b border-gray-700">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
          <div className="flex items-center justify-between">
            <div className="flex items-center gap-4">
              <Link
                href="/presentations"
                className="text-gray-400 hover:text-white transition-colors"
              >
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  className="h-6 w-6"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={2}
                    d="M10 19l-7-7m0 0l7-7m-7 7h18"
                  />
                </svg>
              </Link>
              <h1 className="text-xl font-semibold text-white">{slideshow.name}</h1>
            </div>
          </div>
        </div>
      </header>

      {/* Slideshow */}
      <main className="flex items-center justify-center p-4 md:p-8">
        <div className="w-full max-w-6xl">
          <SlideshowContainer
            slug={slug}
            className="rounded-lg overflow-hidden shadow-2xl"
          />
        </div>
      </main>
    </div>
  );
}
