'use client';

import { Phone } from 'lucide-react';
import { BRAND } from '@/lib/brand';

// Nagłówek panelu w stylu gard-house.pl: logo, nazwa konfiguratora i telefony do oddziałów.
export default function BrandHeader() {
  return (
    <header className="flex items-center justify-between gap-3 px-3 pb-2 pt-3 md:px-6 md:pb-3 md:pt-5">
      <a href={BRAND.mainSite} target="_blank" rel="noopener" className="flex min-w-0 items-center gap-3">
        {/* eslint-disable-next-line @next/next/no-img-element */}
        <img src={BRAND.logoUrl} alt={BRAND.name} width={143} height={45} className="h-9 w-auto shrink-0 md:h-11" />
        <span className="hidden min-w-0 border-l border-[#cfe3c4] pl-3 sm:block">
          <span className="block truncate font-display text-[15px] font-extrabold leading-tight text-zinc-900">Konfigurator garażu 3D</span>
          <span className="block truncate text-[11px] font-medium text-zinc-500">{BRAND.tagline}</span>
        </span>
      </a>
      <div className="flex shrink-0 items-center gap-1.5">
        {BRAND.phones.map((phone, index) => (
          <a key={phone.tel} href={`tel:${phone.tel}`} title={`${phone.label}: ${phone.display}`}
            className={`items-center gap-1.5 rounded-full border border-[#cfe3c4] bg-white px-3 py-1.5 text-[11px] font-bold text-[var(--theme-dark)] transition-colors hover:border-[var(--theme)] ${index === 0 ? 'flex' : 'hidden 2xl:flex'}`}>
            <Phone size={13} className="text-[var(--theme)]" />
            <span className="hidden 2xl:inline">{phone.label}</span>
            <span>{phone.display}</span>
          </a>
        ))}
      </div>
    </header>
  );
}
