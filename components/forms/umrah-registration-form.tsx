"use client"

import type React from "react"

import { useState } from "react"
import { CheckCircle } from "lucide-react"

export default function UmrahRegistrationForm() {
  const [submitted, setSubmitted] = useState(false)
  const [formData, setFormData] = useState({
    umrahType: "",
    name: "",
    country: "",
    city: "",
    numberOfPeople: "",
    preferredTime: "",
    contactMethod: "",
    notes: "",
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    // In production, send to backend API
    console.log("Form submitted:", formData)
    setSubmitted(true)
    setTimeout(() => setSubmitted(false), 5000)
  }

  if (submitted) {
    return (
      <div className="bg-card border border-border rounded-xl p-8 text-center">
        <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <CheckCircle size={32} className="text-primary" />
        </div>
        <h2 className="text-2xl font-bold mb-4 text-foreground">شكرًا لك!</h2>
        <p className="text-foreground mb-4">
          تم استقبال طلبك بنجاح. سيتواصل معك فريق رحلة أجر من مؤسسة العنقاء في أقرب وقت ممكن عبر الهاتف أو واتساب.
        </p>
        <p className="text-muted-foreground">نشكرك على اهتمامك وندعو لك برحلة عمرة مباركة.</p>
      </div>
    )
  }

  return (
    <form onSubmit={handleSubmit} className="bg-card border border-border rounded-xl p-8 space-y-6">
      <div className="bg-accent/10 border border-accent/20 rounded-lg p-4">
        <p className="text-accent text-sm font-medium">
          ℹ️ هذه مرحلة تسجيل مبدئي. بعد الإرسال، سيتواصل معك فريق رحلة أجر لاستكمال التفاصيل والتأكيد.
        </p>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">نوع العمرة *</label>
        <select
          name="umrahType"
          value={formData.umrahType}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر نوع العمرة</option>
          <option value="regular">عمرة عادية</option>
          <option value="muhammadan">العمرة المحمدية لإحياء سنن الرسول ﷺ</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">الاسم الكامل *</label>
        <input
          type="text"
          name="name"
          value={formData.name}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="أدخل اسمك الكامل"
        />
      </div>

      <div className="grid md:grid-cols-2 gap-4">
        <div>
          <label className="block text-sm font-medium mb-2">الدولة *</label>
          <input
            type="text"
            name="country"
            value={formData.country}
            onChange={handleChange}
            required
            className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
            placeholder="الدولة"
          />
        </div>
        <div>
          <label className="block text-sm font-medium mb-2">المدينة *</label>
          <input
            type="text"
            name="city"
            value={formData.city}
            onChange={handleChange}
            required
            className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
            placeholder="المدينة"
          />
        </div>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">عدد الأشخاص *</label>
        <input
          type="number"
          name="numberOfPeople"
          value={formData.numberOfPeople}
          onChange={handleChange}
          required
          min="1"
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="عدد الأشخاص"
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">الوقت المفضّل</label>
        <input
          type="text"
          name="preferredTime"
          value={formData.preferredTime}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="مثال: صيف 2025 أو في أي وقت"
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">وسيلة التواصل *</label>
        <select
          name="contactMethod"
          value={formData.contactMethod}
          onChange={handleChange}
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        >
          <option value="">اختر وسيلة التواصل</option>
          <option value="whatsapp">واتساب</option>
          <option value="phone">الهاتف</option>
          <option value="email">البريد الإلكتروني</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">رقم التواصل *</label>
        <input
          type="text"
          placeholder="رقم الهاتف أو البريد الإلكتروني"
          required
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2">ملاحظات إضافية</label>
        <textarea
          name="notes"
          value={formData.notes}
          onChange={handleChange}
          className="w-full px-4 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input"
          placeholder="أي معلومات إضافية تود مشاركتها معنا"
          rows={4}
        />
      </div>

      <button
        type="submit"
        className="w-full py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors"
      >
        إرسال الطلب
      </button>
    </form>
  )
}
