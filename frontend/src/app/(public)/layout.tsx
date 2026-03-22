import { CMSData } from '@/types';
import { fetchTenantData } from '@/lib/api';

interface TenantLayoutProps {
  children: React.ReactNode;
  params: Promise<{ subdomain: string }>;
}

export default async function TenantLayout({ children, params }: TenantLayoutProps) {
  const { subdomain } = await params;
  const data = await fetchTenantData(subdomain, 60);

  if (!data) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <h1 className="text-4xl font-bold mb-4">404</h1>
          <p className="text-gray-600">Organization not found</p>
        </div>
      </div>
    );
  }

  return (
    <div
      className="min-h-screen"
      style={{
        ['--color-primary' as string]: data.settings.theme.primary,
        ['--color-accent' as string]: data.settings.theme.accent,
      }}
    >
      {children}
    </div>
  );
}

export async function generateMetadata({ params }: TenantLayoutProps) {
  const { subdomain } = await params;
  const data = await fetchTenantData(subdomain, 60);

  return {
    title: data?.settings.name || 'Organization',
    description: `Website resmi ${data?.settings.name || 'Organization'}`,
    icons: {
      icon: data?.settings.favicon_url || '/favicon.ico',
    },
  };
}
