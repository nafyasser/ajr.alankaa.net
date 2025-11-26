"use client"

import type React from "react"

import { useState } from "react"
import { CheckCircle } from "lucide-react"

export default function ContactForm() {
  const [submitted, setSubmitted] = useState(false)
  const [formData, setFormData] = useState({
    name: "",
    inquiryType: "",
    message: "",
    contact: "",
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    console.log("Contact form submitted:", formData)
    setSubmitted(true)
    setTimeout(() => setSubmitted(false), 5000)
  }

  if (submitted) {
    return (
      <div className="bg-card border border-border rounded-xl p-8 text-center">
        <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
          <CheckCircle size={32} className="text-primary" />
        </div>
        <h2 className="text-xl font-bold mb-2 text-foreground">تم إرسال الرسالة</h2>
        <p className="text-muted-foreground text-sm">شكرًا لتواصلك. سنعاود التواصل معك قريبًا.</p>
      </div>
    )
  }

  return (
    <form onSubmit={handleSubmit} className="bg-card border border-border rounded-xl p-6 space-y-4">
      <div>
        <label className="block text-sm font-medium mb-2 text-foreground">الاسم *</label>
        <input
          type="text"
          name="name"
          value={formData.name}
          onChange={handleChange}
          required
          className="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input text-sm"
          placeholder="اسمك"
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2 text-foreground">نوع الاستفسار *</label>
        <select
          name="inquiryType"
          value={formData.inquiryType}
          onChange={handleChange}
          required
          className="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input text-sm"
        >
          <option value="">اختر نوع الاستفسار</option>
          <option value="general">استفسار عام</option>
          <option value="technical">مشكلة تقنية</option>
          <option value="partnership">شراكة</option>
          <option value="other">أخرى</option>
        </select>
      </div>

      <div>
        <label className="block text-sm font-medium mb-2 text-foreground">رسالتك *</label>
        <textarea
          name="message"
          value={formData.message}
          onChange={handleChange}
          required
          className="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input text-sm"
          placeholder="اكتب رسالتك هنا"
          rows={4}
        />
      </div>

      <div>
        <label className="block text-sm font-medium mb-2 text-foreground">رقم التواصل أو البريد *</label>
        <input
          type="text"
          name="contact"
          value={formData.contact}
          onChange={handleChange}
          required
          className="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary bg-input text-sm"
          placeholder="رقم الهاتف أو البريد الإلكتروني"
        />
      </div>

      <button
        type="submit"
        className="w-full py-2 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-colors text-sm"
      >
        إرسال الرسالة
      </button>
    </form>
  )
}
