import Image from "next/image";
import Link from "next/link";
import Reveal from "@/components/Reveal";

export default function AboutPage() {
  return (
    <main className="page-shell editorial-page">
      <section className="editorial-hero">
        <span className="eyebrow">About Aljeel Fund</span>
        <h1>Local projects need people behind them.</h1>
        <p>Aljeel Fund is a place for community groups to explain their work and ask for support.</p>
      </section>
      <div className="editorial-split">
        <div className="editorial-image">
          <Image
            src="/images/moroccan-artisan-workshop-pottery-craft--5.jpg"
            alt="A creative group working together in a local craft workshop"
            fill
            sizes="(max-width: 800px) 100vw, 50vw"
          />
        </div>
        <Reveal>
          <span className="eyebrow">Why Aljeel exists</span>
          <h2>Make the work easier to find.</h2>
          <p>Across Morocco, local groups run classes, repair shared spaces, care for land and water, and keep small businesses going. Many need a clear way to tell people what they are doing and what support would help.</p>
          <p>Aljeel brings those projects into one place. People can compare plans, follow progress and contribute through this demo platform.</p>
        </Reveal>
      </div>
      <section className="values-section">
        <Reveal className="section-heading">
          <div>
            <span className="eyebrow">What we stand for</span>
            <h2>
              How we work.
            </h2>
          </div>
        </Reveal>
        <div className="values-grid">
          {[
            [
              "01",
              "Local decisions",
              "Project teams set the goal and decide how to do the work.",
            ],
            [
              "02",
              "Clear plans",
              "Each campaign explains its need, budget and next steps.",
            ],
            [
              "03",
              "Open updates",
              "Teams can post progress so supporters can see what has happened.",
            ],
          ].map(([n, t, d]) => (
            <Reveal key={n}>
              <article className="value-card">
                <span>{n}</span>
                <h3>{t}</h3>
                <p>{d}</p>
              </article>
            </Reveal>
          ))}
        </div>
      </section>
      <section className="brand-showcase">
        <div className="brand-showcase-copy">
          <span className="eyebrow">The Aljeel identity</span>
          <h2>
            Rooted in Morocco.
            <br />
            <em>Open to everyone.</em>
          </h2>
          <p>
            The original emblem and wordmark stay at the centre of Aljeel's visual identity.
          </p>
          <div className="palette-row">
            <span title="Aljeel mauve" />
            <span title="Deep plum" />
            <span title="Warm ivory" />
            <span title="Soft rose" />
          </div>
          <small>#6C535D · Aljeel mauve · Original supplied logo</small>
        </div>
        <div
          className="laptop-mockup"
          aria-label="Aljeel Fund website displayed on a laptop"
        >
          <div className="laptop-screen">
            <div className="mock-site-nav">
              <Image
                src="/brand/aljeel-wordmark.png"
                alt="Aljeel Fund"
                width={90}
                height={45}
              />
              <span>Explore&nbsp;&nbsp; About&nbsp;&nbsp; Join us</span>
            </div>
            <div className="mock-site-hero">
              <div>
                <small>ALJEEL FUND</small>
                <h3>
                  Fund What
                  <br />
                  <em>Keeps Us Humane.</em>
                </h3>
                <span>Discover ideas with a human heart.</span>
              </div>
              <Image
                src="/images/moroccan-artisan-workshop-pottery-craft--3.jpg"
                alt="Atelier project preview"
                width={240}
                height={150}
              />
            </div>
            <div className="mock-site-bottom">
              <span>COMMUNITY PROJECTS</span>
              <span>01 / 18 &nbsp; • &nbsp; MARRAKECH</span>
            </div>
          </div>
          <div className="laptop-base" />
        </div>
      </section>
      <section className="story-section about-story">
        <div className="story-image">
          <Image
            src="/images/moroccan-artisan-workshop-pottery-craft--2.jpg"
            alt="Traditional craft workshop detail"
            fill
            sizes="(max-width: 800px) 100vw, 50vw"
          />
        </div>
        <Reveal className="story-copy">
          <span className="eyebrow">Our promise</span>
          <h2>
            Fund What <em>Keeps Us Humane.</em>
          </h2>
          <p>
            We are not here to decide which ideas matter. We are here to help
            the people who care about them find each other.
          </p>
          <Link className="button button-light" href="/projets">
            Meet the projects ↗
          </Link>
        </Reveal>
      </section>
      <section className="closing-note">
        <Image
          src="/brand/aljeel-emblem.png"
          alt="Aljeel Fund emblem"
          width={72}
          height={78}
        />
        <p>Aljeel — a generation, growing together.</p>
        <Link href="/create-project" className="text-link">
          Bring your idea to Aljeel ↗
        </Link>
      </section>
    </main>
  );
}
