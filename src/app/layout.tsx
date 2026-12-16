import type { Metadata } from "next";
import "@fontsource/heebo/400.css";
import "@fontsource/heebo/500.css";
import "@fontsource/heebo/700.css";
import "@fontsource/heebo/900.css";
import "@fontsource/mukta/600.css";
import "@fontsource/mukta/700.css";
import "@fontsource/mukta/800.css";
import "./globals.css";
import { BRAND } from "@/lib/brand";

export const metadata: Metadata = {
  title: `Konfigurator garaży 3D – ${BRAND.name}`,
  description: `Zaprojektuj garaż w 3D i poproś ${BRAND.name} o wycenę online.`,
  icons: { icon: BRAND.faviconUrl },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="pl" className="antialiased">
      <body>{children}</body>
    </html>
  );
}
