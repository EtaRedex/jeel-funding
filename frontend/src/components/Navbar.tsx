"use client";

import Image from "next/image";
import Link from "next/link";
import { useState } from "react";
import { useTheme } from "@/components/ThemeProvider";

export default function Navbar() {
  const [menuOpen, setMenuOpen] = useState(false);
  const { theme, toggleTheme } = useTheme();

  const links = [
    { href: "/", label: "Home" },
    { href: "/projets", label: "Explore Projects" },
    { href: "/how-it-works", label: "How It Works" },
    { href: "/about", label: "About Us" },
  ];

  return (
    <header className="site-header">
      <div className="nav-shell">
        <Link href="/" className="brand" aria-label="Aljeel Fund home">
          <Image
            src="/brand/aljeel-wordmark.png"
            alt="Aljeel Fund"
            width={180}
            height={90}
            priority
            className="brand-wordmark"
          />
        </Link>

        <nav aria-label="Main navigation" className={`main-nav ${menuOpen ? "menu-open" : ""}`}>
          {links.map((link) => (
            <Link
              key={link.href}
              href={link.href}
              onClick={() => setMenuOpen(false)}
            >
              {link.label}
            </Link>
          ))}
          <Link className="nav-join-mobile" href="/inscription">
            Become a Funder
          </Link>
        </nav>

        <div className="nav-actions">
          <button
            className="theme-toggle"
            type="button"
            onClick={toggleTheme}
            aria-label={`Switch to ${theme === "dark" ? "light" : "dark"} mode`}
            title="Toggle color theme"
          >
            {theme === "dark" ? "☼" : "☾"}
          </button>
          <Link className="nav-signin" href="/connexion">
            Sign In
          </Link>
          <Link className="nav-join" href="/inscription">
            Become a Funder <span aria-hidden="true">↗</span>
          </Link>
          <button
            className="menu-toggle"
            type="button"
            onClick={() => setMenuOpen((open) => !open)}
            aria-expanded={menuOpen}
            aria-label={menuOpen ? "Close navigation" : "Open navigation"}
          >
            {menuOpen ? "×" : "☰"}
          </button>
        </div>
      </div>
    </header>
  );
}
