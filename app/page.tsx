import Navigation from "@/components/navigation"
import AnnouncementBanner from "@/components/announcement-banner"
import Hero from "@/components/hero"
import ParticipationCards from "@/components/participation-cards"
import MuhammadanUmrahSection from "@/components/muhammadan-umrah-section"
import ProcessSection from "@/components/process-section"
import FoundationIntro from "@/components/foundation-intro"
import Footer from "@/components/footer"

export default function Home() {
  return (
    <main className="min-h-screen bg-background">
      <Navigation />
      <AnnouncementBanner />
      <Hero />
      <ParticipationCards />
      <MuhammadanUmrahSection />
      <ProcessSection />
      <FoundationIntro />
      <Footer />
    </main>
  )
}
