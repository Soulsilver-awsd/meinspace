@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-neutral-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm dark:bg-neutral-800 dark:text-gray-100']) }}>
