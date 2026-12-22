"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";

export default function LoginPage() {
  const router = useRouter();
  const [error, setError] = useState("");
  function submit(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const email = String(form.get("email") || "");
    const password = String(form.get("password") || "");
    if (!email.includes("@") || password.length < 4) {
      setError(
        "Enter an email address and a password of at least four characters.",
      );
      return;
    }
    localStorage.setItem(
      "aljeel-user",
      JSON.stringify({
        name: email.split("@")[0].replace(/[._-]/g, " "),
        email,
      }),
    );
    router.push("/dashboard");
  }
  return (
    <main className="auth-page">
      <div className="auth-art">
        <span className="eyebrow">Aljeel Fund</span>
        <h1>Sign in to see your projects.</h1>
        <p>Check campaigns you have supported and projects you have started.</p>
      </div>
      <form className="auth-card" onSubmit={submit}>
        <span className="eyebrow">Your Aljeel account</span>
        <h2>Sign in</h2>
        <label className="field-label">
          Email
          <input
            name="email"
            required
            type="email"
            placeholder="you@example.com"
          />
        </label>
        <label className="field-label">
          Password
          <input
            name="password"
            required
            type="password"
            placeholder="Your password"
          />
        </label>
        {error && <p className="form-error">{error}</p>}
        <button className="button button-primary full-width">Sign in</button>
        <p className="auth-hint">
          Demo mode: any valid email and a 4-character password will work.
        </p>
        <p className="auth-switch">
          New to Aljeel? <Link href="/inscription">Join the community</Link>
        </p>
      </form>
    </main>
  );
}
