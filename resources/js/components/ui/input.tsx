import * as React from "react"

import { cn } from "@/lib/utils"

function Input({ className, type, ...props }: React.ComponentProps<"input">) {
  return (
    <input
      type={type}
      data-slot="input"
      className={cn(
        "border-input bg-background placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground block h-11 w-full min-w-0 rounded-md border px-3 text-base transition-[border-color,box-shadow] outline-none disabled:pointer-events-none disabled:opacity-50 md:h-8.5 md:px-2.5 md:text-sm",
        "focus-visible:border-ring focus-visible:ring-1 focus-visible:ring-ring",
        "aria-invalid:border-danger-text",
        className
      )}
      {...props}
    />
  )
}

export { Input }
