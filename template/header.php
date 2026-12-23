<?php
require_once __DIR__ . '/../helper.php';
?>

<header class="">
    <div class="container !py-0">
        <div class="flex justify-between">
            <div class="grid place-items-center">
                <a href="<?= $domain ?>">
                    <img
                        src="<?= $domain . ($logoPanjang ?? $logo) ?>"
                        class="w-20 rounded m-auto"
                        alt="logo" />
                </a>
            </div>
            <div class="flex items-center">
                <nav>
                    <button
                        title="open nav"
                        id="openNav"
                        class="my-gradient hover:!bg-none hover:!bg-primary-hover p-1 rounded md:hidden">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="size-8 stroke-slate-100 hover:stroke-slate-200">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <!-- laptop -->
                    <ul
                        class="hidden md:flex flex-col md:flex-row gap-8 lg:gap-11 [&_li]:flex [&_li]:items-center [&_li_a]:font-medium [&_li_a]:text-slate-700 hover:[&_li_a]:text-primary-hover hover:[&_li]:scale-110 hover:[&_li]:transition-all">
                        <?php if (count($menu) > 0) : ?>
                            <?php foreach ($menu as $item) : ?>
                                <li><a href="<?= $item[1] ?>"><?= $item[0] ?></a></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <a
                            href="<?= $link_whatsapp ?>"
                            target="_blank"
                            class="flex gap-2 px-5 py-2 my-gradient hover:!bg-none hover:!bg-primary-hover text-slate-200 rounded-lg w-min">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="size-6">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                            Pesan
                        </a>
                    </ul>
                    <!-- laptop -->

                    <!-- mobile -->
                    <ul
                        class="fixed h-screen inset-0 py-20 px-5 z-20 bg-slate-950/90 md:hidden !hidden"
                        id="popupNav">
                        <div
                            class="bg-white h-full rounded flex p-5 flex-col md:flex-row gap-5 [&_li]:flex [&_li]:items-center [&_li_a]:font-medium [&_li_a]:text-slate-700 hover:[&_li_a]:text-primary-hover hover:[&_li]:transition-all hover:[&_li_a]:scale-110 relative">
                            <button
                                title="close nav"
                                id="closeNav"
                                class="absolute right-5 top-5 my-gradient hover:!bg-none hover:!bg-primary-hover p-1 rounded md:hidden">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="size-6 stroke-slate-100 hover:stroke-slate-200">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <?php if (count($menu) > 0) : ?>
                                <?php foreach ($menu as $item) : ?>
                                    <li><a href="<?= $item[1] ?>"><?= $item[0] ?></a></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <a
                                href="<?= $link_whatsapp ?>"
                                target="_blank"
                                class="flex gap-2 px-5 py-2 my-gradient hover:!bg-none hover:!bg-primary-hover text-slate-200 rounded-lg w-min">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="size-6">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                </svg>
                                Pesan
                            </a>
                        </div>
                    </ul>
                    <!-- mobile -->
                </nav>
            </div>
        </div>
    </div>
</header>