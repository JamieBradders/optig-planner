/** The large title of a setup or sign-in page. */
export function AuthCardTitle({ children }: { children: string }) {
    return (
        <h1 className="text-[28px] leading-tight font-bold tracking-[-0.025em]">
            {children}
        </h1>
    );
}
