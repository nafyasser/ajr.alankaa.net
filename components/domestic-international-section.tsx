export default function DomesticInternationalSection() {
  return (
    <section className="bg-primary/5 py-16 md:py-24 px-4 md:px-6 border-y border-border">
      <div className="max-w-4xl mx-auto">
        <div className="flex items-center gap-4 mb-8">
          <div className="w-12 h-12 bg-accent rounded-lg flex items-center justify-center text-2xl">🌍</div>
          <h2 className="text-3xl md:text-4xl font-bold">من داخل البلد وخارجه</h2>
        </div>

        <div className="bg-card border border-border rounded-xl p-8">
          <p className="text-foreground text-lg leading-relaxed mb-6">
            يمكن للراغبين والتبرّعين استخدام منصة رحلة أجر سواء كانوا من داخل المملكة العربية السعودية أو من خارجها.
          </p>
          <p className="text-foreground text-lg leading-relaxed">
            جميع الترتيبات المالية في المرحلة الأولى تتم بالتواصل المباشر من فريق مؤسسة العنقاء لضمان الأمان والشفافية.
          </p>
        </div>
      </div>
    </section>
  )
}
