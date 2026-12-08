import { Link } from '@inertiajs/react';
import { Headset } from 'lucide-react';

interface AuthLayoutProps {
    children: React.ReactNode;
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    return (
        <div className="grid min-h-svh bg-[#f3f8f5] lg:grid-cols-[minmax(320px,0.9fr)_1.1fr]">
            <section className="relative hidden flex-col justify-between overflow-hidden bg-emerald-950 p-10 text-white lg:flex xl:p-14">
                <div className="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl" />
                <div className="absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-teal-400/10 blur-3xl" />
                <Link href={route('home')} className="relative flex items-center gap-3 font-semibold">
                    <span className="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 shadow-lg shadow-black/20">
                        <Headset className="h-6 w-6" />
                    </span>
                    <span className="text-xl tracking-tight">IT Helpdesk</span>
                </Link>
                <div className="relative max-w-md">
                    <p className="text-sm font-semibold tracking-[0.2em] text-emerald-300 uppercase">Support Ticket Management</p>
                    <h2 className="mt-4 text-4xl leading-tight font-bold xl:text-5xl">Reliable support starts here.</h2>
                    <p className="mt-5 max-w-sm text-base leading-7 text-emerald-100/75">
                        Track requests, connect employees with technicians, and keep your organization running smoothly.
                    </p>
                </div>
                <p className="relative text-xs text-emerald-100/60">IT Helpdesk · Support made simple</p>
            </section>

            <main className="flex min-h-svh items-center justify-center px-5 py-10 sm:px-8">
                <div className="w-full max-w-md">
                    <div className="mb-8 flex flex-col items-center gap-4 text-center lg:hidden">
                        <span className="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-700 text-white shadow-md">
                            <Headset className="h-6 w-6" />
                        </span>
                        <span className="font-semibold">IT Helpdesk</span>
                    </div>
                    <div className="rounded-2xl border border-emerald-950/5 bg-white p-6 shadow-xl shadow-emerald-950/5 sm:p-9">
                        <div className="mb-8 space-y-2 text-center">
                            <h1 className="text-2xl font-bold tracking-tight">{title}</h1>
                            <p className="text-muted-foreground text-sm">{description}</p>
                        </div>
                        {children}
                    </div>
                    <p className="text-muted-foreground mt-6 text-center text-xs">Secure access to your support workspace</p>
                </div>
            </main>
        </div>
    );
}
