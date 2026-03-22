import { CMSData, ApiResponse } from '@/types';

const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

/**
 * Fetch tenant data from API
 * @param subdomain - The tenant's subdomain
 * @param revalidate - Revalidation time in seconds (for ISR)
 */
export async function fetchTenantData(
  subdomain: string,
  revalidate: number = 60
): Promise<CMSData | null> {
  try {
    const res = await fetch(`${API_URL}/api/${subdomain}`, {
      next: { revalidate },
    });

    if (!res.ok) {
      console.error('Failed to fetch tenant data:', res.status);
      return null;
    }

    const json: ApiResponse<CMSData> = await res.json();

    if (json.success && json.data) {
      return json.data;
    }

    return null;
  } catch (error) {
    console.error('Error fetching tenant data:', error);
    return null;
  }
}

/**
 * Fetch individual sections from API
 */
export async function fetchHeroSection(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/hero`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchVisionMission(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/vision-mission`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchOrganization(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/organization`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchPrograms(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/programs`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchGallery(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/gallery`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchGlobeLocations(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/globe-locations`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

export async function fetchFaqs(subdomain: string) {
  const res = await fetch(`${API_URL}/api/${subdomain}/faqs`, {
    next: { revalidate: 60 },
  });
  const json = await res.json();
  return json.success ? json.data : null;
}

/**
 * AI Chat API
 */
export async function sendChatMessage(
  subdomain: string,
  message: string,
  history: Array<{ role: string; content: string }> = []
): Promise<{ success: boolean; response?: string; error?: string }> {
  try {
    const res = await fetch(`${API_URL}/api/${subdomain}/ai/chat`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ message, history }),
    });

    const json = await res.json();
    return json;
  } catch (error) {
    console.error('Error sending chat message:', error);
    return {
      success: false,
      error: 'Failed to send message. Please try again.',
    };
  }
}
