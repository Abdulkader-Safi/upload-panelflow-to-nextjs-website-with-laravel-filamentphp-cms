'use client';

import { useState, useEffect } from 'react';

interface IframeSlideshowProps {
  slug: string;
  className?: string;
}

const BACKEND_URL = process.env.NEXT_PUBLIC_BACKEND_URL || 'http://localhost:8000';

export function IframeSlideshow({ slug, className = '' }: IframeSlideshowProps) {
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(false);

  // Listen for navigation messages from iframe
  useEffect(() => {
    const handleMessage = (event: MessageEvent) => {
      if (event.data?.type === 'paneflow-navigate' && event.data?.url) {
        // Open link in new tab
        window.open(event.data.url, '_blank');
      }
    };

    window.addEventListener('message', handleMessage);
    return () => window.removeEventListener('message', handleMessage);
  }, []);

  // Use embed mode to hide pagination and fit content
  const previewUrl = `${BACKEND_URL}/slideshow/${slug}/preview?embed`;

  return (
    <div className={`relative ${className}`}>
      {loading && !error && (
        <div className="absolute inset-0 flex items-center justify-center bg-gray-100 rounded-lg">
          <div className="flex flex-col items-center gap-3">
            <div className="animate-spin rounded-full h-10 w-10 border-b-2 border-gray-900" />
            <p className="text-sm text-gray-600">Loading presentation...</p>
          </div>
        </div>
      )}
      {error && (
        <div className="absolute inset-0 flex items-center justify-center bg-red-50 text-red-600 rounded-lg">
          <div className="text-center">
            <p className="font-medium">Failed to load presentation</p>
            <button
              onClick={() => {
                setError(false);
                setLoading(true);
              }}
              className="mt-2 text-sm underline hover:no-underline"
            >
              Try again
            </button>
          </div>
        </div>
      )}
      <iframe
        src={previewUrl}
        className="w-full h-full border-0 rounded-lg"
        onLoad={() => setLoading(false)}
        onError={() => {
          setLoading(false);
          setError(true);
        }}
        title={`Presentation: ${slug}`}
        sandbox="allow-scripts allow-same-origin allow-popups allow-forms"
        allow="fullscreen"
      />
    </div>
  );
}
