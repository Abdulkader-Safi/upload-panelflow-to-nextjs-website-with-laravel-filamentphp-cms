import { getAllSlideshows } from "@/lib/api/slideshows";
import { SlideshowList } from "@/components/slideshow";
import { Slideshow } from "@/types/slideshow";

export const metadata = {
  title: "Presentations",
  description: "Browse all available presentations",
};

export default async function PresentationsPage() {
  let slideshows: Slideshow[] = [];

  try {
    slideshows = await getAllSlideshows();
  } catch (error) {
    console.error("Failed to fetch slideshows:", error);
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-900">Presentations</h1>
          <p className="mt-2 text-gray-600">
            Browse and view all available presentations
          </p>
        </div>

        <SlideshowList slideshows={slideshows} />
      </div>
    </div>
  );
}
