import { CMSData } from '@/types';
import { fetchTenantData } from '@/lib/api';
import Navbar from '@/components/Navbar';
import Hero from '@/components/Hero';
import VisionMission from '@/components/VisionMission';
import OrganizationChart from '@/components/OrganizationChart';
import Programs from '@/components/Programs';
import Gallery from '@/components/Gallery';
import FAQ from '@/components/FAQ';
import Footer from '@/components/Footer';
import GlobeSection from '@/components/Globe';
import AIAssistant from '@/components/AIAssistant';

interface TenantPageProps {
  params: Promise<{ subdomain: string }>;
}

export default async function TenantPage({ params }: TenantPageProps) {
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

  const hasGlobeLocations = data.globe_locations && data.globe_locations.length > 0;

  return (
    <>
      <Navbar settings={data.settings} />

      <main>
        {/* Hero Section */}
        {data.hero && <Hero data={data.hero} theme={data.settings.theme} />}

        {/* Vision & Mission */}
        {(data.vision_missions.vision.length > 0 ||
          data.vision_missions.missions.length > 0) && (
          <VisionMission
            visions={data.vision_missions.vision}
            missions={data.vision_missions.missions}
            theme={data.settings.theme}
          />
        )}

        {/* 3D Globe Section */}
        {hasGlobeLocations && (
          <GlobeSection
            locations={data.globe_locations}
            theme={data.settings.theme}
          />
        )}

        {/* Organization Chart */}
        {data.organization.length > 0 && (
          <OrganizationChart
            members={data.organization}
            theme={data.settings.theme}
          />
        )}

        {/* Programs */}
        {data.programs.length > 0 && (
          <Programs programs={data.programs} theme={data.settings.theme} />
        )}

        {/* Gallery */}
        {data.gallery.length > 0 && (
          <Gallery items={data.gallery} theme={data.settings.theme} />
        )}

        {/* FAQ */}
        {data.faqs.length > 0 && (
          <FAQ faqs={data.faqs} theme={data.settings.theme} />
        )}
      </main>

      <Footer settings={data.settings} />

      {/* AI Assistant */}
      {data.settings.ai_enabled && (
        <AIAssistant
          subdomain={data.settings.subdomain}
          tenantName={data.settings.name}
          systemPrompt={data.settings.gemini_prompt}
          theme={data.settings.theme}
        />
      )}
    </>
  );
}
