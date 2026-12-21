// Wirtualne muzeum (/historia): galeria protokołów w podziale na lata i czytelnia ze skanem,
// transkrypcją i czytaniem na głos (Web Speech API). Dane osadza widok user/historia w #muzeum-dane.
import { createApp, ref, computed, watch, nextTick, onMounted, onBeforeUnmount } from '/assets/js/vendor/vue-3.5.48.esm-browser.prod.js';

const dane = JSON.parse(document.getElementById('muzeum-dane').textContent);

// ---------- czytanie na głos ----------

// tekst do syntezatora: bez znaczników niepewnych odczytów i z rozwiniętymi skrótami z protokołów
function doMowy(tekst) {
    return tekst
        .replace(/\[(\?|nieczytelne)\]/g, '')
        .replace(/\bObyw\./g, 'Obywatel')
        .replace(/\bob\./g, 'obywatel')
        .replace(/\bp\.\s?poż\./g, 'przeciwpożarowej')
        .replace(/\bzł\b/g, 'złotych')
        .replace(/\bgodz\./g, 'godzinie')
        .replace(/\s+/g, ' ')
        .trim();
}

// długie wypowiedzi Chrome potrafi uciąć po ok. 15 s - mówimy zdaniami
function naZdania(tekst) {
    return (tekst.match(/[^.!?;:]+[.!?;:]*/g) || [tekst]).map(z => z.trim()).filter(Boolean);
}

function useLektor() {
    const wspierany = 'speechSynthesis' in window;
    const stan = ref('stop'); // stop | gra | pauza
    const aktywny = ref(-1); // indeks czytanego akapitu
    const tempo = ref(1);
    let kolejka = [];
    let pozycja = 0;
    let sesja = 0;

    function glos() {
        const glosy = speechSynthesis.getVoices().filter(g => g.lang && g.lang.toLowerCase().startsWith('pl'));
        return glosy.find(g => /natural|neural|online|google/i.test(g.name)) || glosy[0] || null;
    }

    function mow(nrSesji) {
        if (nrSesji !== sesja) return;
        if (pozycja >= kolejka.length) { zatrzymaj(); return; }
        const { tekst, akapit } = kolejka[pozycja];
        aktywny.value = akapit;
        const u = new SpeechSynthesisUtterance(tekst);
        u.lang = 'pl-PL';
        u.rate = tempo.value;
        const g = glos();
        if (g) u.voice = g;
        u.onend = () => { if (nrSesji === sesja) { pozycja++; mow(nrSesji); } };
        u.onerror = (e) => { if (nrSesji === sesja && e.error !== 'interrupted' && e.error !== 'canceled') zatrzymaj(); };
        speechSynthesis.speak(u);
    }

    function czytaj(akapity, odAkapitu = 0) {
        if (!wspierany) return;
        speechSynthesis.cancel();
        sesja++;
        kolejka = [];
        akapity.forEach((tekst, akapit) => {
            if (akapit < odAkapitu) return;
            naZdania(doMowy(tekst)).forEach(z => kolejka.push({ tekst: z, akapit }));
        });
        pozycja = 0;
        stan.value = 'gra';
        mow(sesja);
    }

    function pauza() {
        if (stan.value === 'gra') { speechSynthesis.pause(); stan.value = 'pauza'; }
        else if (stan.value === 'pauza') { speechSynthesis.resume(); stan.value = 'gra'; }
    }

    function zatrzymaj() {
        sesja++;
        if (wspierany) speechSynthesis.cancel();
        stan.value = 'stop';
        aktywny.value = -1;
    }

    if (wspierany) speechSynthesis.getVoices(); // Chrome ładuje listę głosów leniwie

    return { wspierany, stan, aktywny, tempo, czytaj, pauza, zatrzymaj };
}

// ---------- przeglądarka skanu: powiększanie i przesuwanie ----------

const SkanPodglad = {
    props: { skan: Object, opis: String },
    setup(props) {
        const skala = ref(1);
        const x = ref(0);
        const y = ref(0);
        const ladowanie = ref(true);
        let start = null;

        watch(() => props.skan && props.skan.plik, () => { reset(); ladowanie.value = true; });

        function reset() { skala.value = 1; x.value = 0; y.value = 0; }
        function zoom(o, srodek) {
            const nowa = Math.min(5, Math.max(1, +(skala.value * o).toFixed(2)));
            if (srodek) { // przybliżamy w punkt pod kursorem
                const k = nowa / skala.value;
                x.value = srodek.x - (srodek.x - x.value) * k;
                y.value = srodek.y - (srodek.y - y.value) * k;
            }
            skala.value = nowa;
            if (nowa === 1) reset();
        }
        function punkt(e) {
            const r = e.currentTarget.getBoundingClientRect();
            return { x: e.clientX - r.left - r.width / 2, y: e.clientY - r.top - r.height / 2 };
        }
        function kolko(e) { zoom(e.deltaY < 0 ? 1.15 : 1 / 1.15, punkt(e)); }
        function dwuklik(e) { skala.value > 1 ? reset() : zoom(2.5, punkt(e)); }
        function wcisniety(e) {
            if (skala.value === 1) return;
            start = { px: e.clientX, py: e.clientY, x: x.value, y: y.value };
            e.currentTarget.setPointerCapture(e.pointerId);
        }
        function ruch(e) {
            if (!start) return;
            x.value = start.x + e.clientX - start.px;
            y.value = start.y + e.clientY - start.py;
        }
        function puszczony() { start = null; }
        const styl = computed(() => ({ transform: `translate(${x.value}px, ${y.value}px) scale(${skala.value})` }));

        return { skala, styl, ladowanie, zoom, reset, kolko, dwuklik, wcisniety, ruch, puszczony };
    },
    template: `
        <div class="muz-skan">
            <div class="muz-skan-pole" :class="{ 'muz-przyblizony': skala > 1 }"
                 @wheel.prevent="kolko" @dblclick="dwuklik" @pointerdown="wcisniety" @pointermove="ruch" @pointerup="puszczony" @pointercancel="puszczony">
                <div v-if="ladowanie" class="muz-skan-ladowanie"><i class="fas fa-circle-notch fa-spin"></i></div>
                <img :src="skan.plik" :alt="opis" :style="styl" draggable="false" @load="ladowanie = false">
            </div>
            <div class="muz-skan-narzedzia">
                <button type="button" @click="zoom(1 / 1.4)" :disabled="skala <= 1" aria-label="Oddal"><i class="fas fa-magnifying-glass-minus"></i></button>
                <span>{{ Math.round(skala * 100) }}%</span>
                <button type="button" @click="zoom(1.4)" :disabled="skala >= 5" aria-label="Przybliż"><i class="fas fa-magnifying-glass-plus"></i></button>
                <button type="button" @click="reset" :disabled="skala === 1" aria-label="Dopasuj"><i class="fas fa-expand"></i></button>
                <a :href="skan.plik" target="_blank" rel="noopener" aria-label="Otwórz skan w nowej karcie"><i class="fas fa-up-right-from-square"></i></a>
            </div>
        </div>`,
};

// ---------- czytelnia: jeden protokół ----------

const Czytelnia = {
    components: { SkanPodglad },
    props: { eksponat: Object, poprzedni: Object, nastepny: Object },
    emits: ['zamknij', 'otworz'],
    setup(props, { emit }) {
        const strona = ref(0);
        const widok = ref(window.innerWidth < 992 ? 'tekst' : 'obok');
        const czcionka = ref(+(localStorage.getItem('muzeum-czcionka') || 18));
        const lektor = useLektor();
        const tekstEl = ref(null);

        // akapity jako czysty tekst - do czytania na głos
        const doCzytania = computed(() => props.eksponat.akapity.map(b =>
            b.typ === 'strona' ? '' : b.punkty ? b.punkty.map((p, i) => (b.typ === 'ol' ? `${(b.start || 1) + i}. ` : '') + p).join('. ') : b.tekst));
        function pokazStrone(nr) {
            const i = props.eksponat.skany.findIndex(s => s.nr === nr);
            if (i >= 0) strona.value = i;
        }

        watch(() => props.eksponat.id, () => { strona.value = 0; lektor.zatrzymaj(); if (tekstEl.value) tekstEl.value.scrollTop = 0; });
        watch(czcionka, v => localStorage.setItem('muzeum-czcionka', v));
        watch(lektor.aktywny, async (i) => {
            if (i < 0) return;
            await nextTick();
            const el = tekstEl.value && tekstEl.value.querySelector(`[data-akapit="${i}"]`);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            // przy czytaniu skan obok przewija się na stronę księgi, z której pochodzi akapit
            const b = props.eksponat.akapity[i];
            if (b && b.strona) pokazStrone(b.strona);
        });

        function klawisz(e) {
            if (e.key === 'Escape') emit('zamknij');
            if (e.target.closest && e.target.closest('input, textarea')) return;
            if (e.key === 'ArrowRight' && props.nastepny) emit('otworz', props.nastepny);
            if (e.key === 'ArrowLeft' && props.poprzedni) emit('otworz', props.poprzedni);
        }
        onMounted(() => { document.addEventListener('keydown', klawisz); document.documentElement.classList.add('muz-zablokowany'); });
        onBeforeUnmount(() => { document.removeEventListener('keydown', klawisz); document.documentElement.classList.remove('muz-zablokowany'); lektor.zatrzymaj(); });

        function czytajOd(i) { lektor.czytaj(doCzytania.value, i); }
        function przelaczCzytanie() { lektor.stan.value === 'stop' ? czytajOd(0) : lektor.pauza(); }

        return { strona, widok, czcionka, lektor, tekstEl, czytajOd, przelaczCzytanie, pokazStrone };
    },
    template: `
        <div class="muz-czytelnia" role="dialog" aria-modal="true" :aria-label="eksponat.etykieta">
            <header class="muz-cz-gora">
                <div class="muz-cz-tytul">
                    <span>{{ eksponat.etykieta }} · {{ eksponat.dataSlownie }}</span>
                    <h2>{{ eksponat.tytul }}</h2>
                </div>
                <div class="muz-cz-widoki" role="tablist">
                    <button type="button" :class="{ aktywny: widok === 'skan' }" @click="widok = 'skan'"><i class="fas fa-scroll"></i> Oryginał</button>
                    <button type="button" class="muz-tylko-duze" :class="{ aktywny: widok === 'obok' }" @click="widok = 'obok'"><i class="fas fa-table-columns"></i> Obok siebie</button>
                    <button type="button" :class="{ aktywny: widok === 'tekst' }" @click="widok = 'tekst'"><i class="fas fa-align-left"></i> Transkrypcja</button>
                </div>
                <div class="muz-cz-nawigacja">
                    <button type="button" :disabled="!poprzedni" @click="$emit('otworz', poprzedni)" aria-label="Poprzedni protokół"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" :disabled="!nastepny" @click="$emit('otworz', nastepny)" aria-label="Następny protokół"><i class="fas fa-chevron-right"></i></button>
                    <button type="button" class="muz-zamknij" @click="$emit('zamknij')" aria-label="Zamknij"><i class="fas fa-xmark"></i></button>
                </div>
            </header>

            <div class="muz-cz-tresc" :class="'muz-widok-' + widok">
                <section class="muz-cz-skan" v-show="widok !== 'tekst'">
                    <transition name="muz-kartka" mode="out-in">
                        <skan-podglad :key="eksponat.skany[strona].plik" :skan="eksponat.skany[strona]"
                            :opis="'Skan strony ' + eksponat.skany[strona].nr + ' księgi – ' + eksponat.etykieta"></skan-podglad>
                    </transition>
                    <div class="muz-cz-strony" v-if="eksponat.skany.length > 1">
                        <button v-for="(s, i) in eksponat.skany" :key="s.plik" type="button" :class="{ aktywny: i === strona }" @click="strona = i">
                            <img :src="s.miniatura" alt="" loading="lazy"><span>s. {{ s.nr }}</span>
                        </button>
                    </div>
                </section>

                <section class="muz-cz-tekst" v-show="widok !== 'skan'">
                    <div class="muz-cz-pasek">
                        <template v-if="lektor.wspierany">
                            <button type="button" class="muz-lektor" :class="{ gra: lektor.stan.value === 'gra' }" @click="przelaczCzytanie">
                                <i class="fas" :class="lektor.stan.value === 'gra' ? 'fa-pause' : 'fa-volume-high'"></i>
                                {{ lektor.stan.value === 'gra' ? 'Pauza' : lektor.stan.value === 'pauza' ? 'Wznów' : 'Czytaj na głos' }}
                            </button>
                            <button v-if="lektor.stan.value !== 'stop'" type="button" @click="lektor.zatrzymaj()" aria-label="Zatrzymaj czytanie"><i class="fas fa-stop"></i></button>
                            <label class="muz-tempo">Tempo
                                <select v-model.number="lektor.tempo.value">
                                    <option :value="0.8">0,8×</option><option :value="1">1×</option><option :value="1.2">1,2×</option><option :value="1.5">1,5×</option>
                                </select>
                            </label>
                        </template>
                        <span class="muz-odstep"></span>
                        <button type="button" @click="czcionka = Math.max(14, czcionka - 2)" aria-label="Mniejsza czcionka">A−</button>
                        <button type="button" @click="czcionka = Math.min(28, czcionka + 2)" aria-label="Większa czcionka">A+</button>
                    </div>

                    <div class="muz-cz-przewijane" ref="tekstEl">
                        <ul class="muz-cz-meta">
                            <li><i class="fas fa-calendar-day"></i> {{ eksponat.dataSlownie }}</li>
                            <li v-if="eksponat.miejsce"><i class="fas fa-location-dot"></i> {{ eksponat.miejsce }}</li>
                            <li v-if="eksponat.obecni"><i class="fas fa-user-group"></i> {{ eksponat.obecni }} obecnych</li>
                            <li><i class="fas fa-book"></i> {{ eksponat.zbiorTytul }}, s. {{ eksponat.skany.map(s => s.nr).join(', ') }}</li>
                        </ul>
                        <p class="muz-cz-opis">{{ eksponat.opis }}</p>
                        <div v-if="eksponat.ciekawostka" class="muz-ciekawostka"><i class="fas fa-lightbulb"></i><span><strong>Ciekawostka:</strong> {{ eksponat.ciekawostka }}</span></div>

                        <article class="muz-papier" :style="{ fontSize: czcionka + 'px' }">
                            <template v-for="(b, i) in eksponat.akapity" :key="i">
                                <button v-if="b.typ === 'strona'" type="button" class="muz-znacznik-strony" :class="{ aktywny: eksponat.skany[strona] && eksponat.skany[strona].nr === b.strona }"
                                    @click="pokazStrone(b.strona); if (widok === 'tekst') widok = 'skan'" :title="'Pokaż skan strony ' + b.strona">
                                    <span>strona {{ b.strona }}</span>
                                </button>
                                <component v-else :is="b.typ === 'ol' ? 'ol' : b.typ === 'ul' ? 'ul' : 'p'" :data-akapit="i" :start="b.start"
                                    :class="{ 'muz-czytany': lektor.aktywny.value === i, 'muz-podpis': b.typ === 'podpis' }"
                                    :title="lektor.wspierany ? 'Kliknij dwukrotnie, aby czytać od tego miejsca' : null" @dblclick="czytajOd(i)">
                                    <template v-if="b.punkty"><li v-for="(p, j) in b.punkty" :key="j">{{ p }}</li></template>
                                    <template v-else>{{ b.tekst }}</template>
                                </component>
                            </template>
                            <p v-if="eksponat.niedokonczony" class="muz-urwany"><i class="fas fa-hourglass-half"></i> W księdze protokół urywa się w tym miejscu.</p>
                        </article>
                        <p class="muz-cz-przypis">Transkrypcja z uwspółcześnioną pisownią. Znak [?] oznacza słowo odczytane niepewnie. Zauważyłeś błąd? <a href="/kontakt">Daj nam znać</a>.</p>
                    </div>
                </section>
            </div>
        </div>`,
};

// ---------- licznik w statystykach ----------

const Licznik = {
    props: { do: Number },
    setup(props) {
        const wartosc = ref(0);
        const el = ref(null);
        onMounted(() => {
            const animuj = () => {
                const t0 = performance.now();
                const krok = (t) => {
                    const p = Math.min(1, (t - t0) / 1400);
                    wartosc.value = Math.round(props.do * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(krok);
                };
                requestAnimationFrame(krok);
            };
            if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) { wartosc.value = props.do; return; }
            const io = new IntersectionObserver(([w]) => { if (w.isIntersecting) { animuj(); io.disconnect(); } });
            io.observe(el.value);
        });
        return { wartosc, el };
    },
    template: `<strong ref="el">{{ wartosc }}</strong>`,
};

// ---------- aplikacja ----------

const App = {
    components: { Czytelnia, Licznik },
    setup() {
        const { eksponaty, lata, statystyki } = dane;
        const rok = ref(null);
        const szukaj = ref('');
        const otwarty = ref(null);

        const normalizuj = s => (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ł/g, 'l');
        const indeks = eksponaty.map(e => normalizuj([e.tytul, e.opis, e.ciekawostka, e.miejsce, e.tekst, e.dataSlownie].join(' ')));

        const widoczne = computed(() => {
            const fraza = normalizuj(szukaj.value.trim());
            return eksponaty.filter((e, i) => (!rok.value || e.rok === rok.value) && (!fraza || indeks[i].includes(fraza)));
        });
        const grupy = computed(() => {
            const g = [];
            widoczne.value.forEach(e => {
                const ostatnia = g[g.length - 1];
                if (ostatnia && ostatnia.rok === e.rok) ostatnia.eksponaty.push(e);
                else g.push({ rok: e.rok, eksponaty: [e] });
            });
            return g;
        });

        const indeksOtwartego = computed(() => otwarty.value ? eksponaty.findIndex(e => e.id === otwarty.value.id) : -1);
        const poprzedni = computed(() => eksponaty[indeksOtwartego.value - 1] || null);
        const nastepny = computed(() => indeksOtwartego.value >= 0 ? eksponaty[indeksOtwartego.value + 1] || null : null);

        // link do konkretnego protokołu: /historia#eksponat-1945-1947-3
        function zHasha() {
            const id = decodeURIComponent(location.hash.replace(/^#eksponat-/, ''));
            otwarty.value = eksponaty.find(e => e.id === id) || null;
        }
        function otworz(e) {
            otwarty.value = e;
            history.replaceState(null, '', '#eksponat-' + e.id);
        }
        function zamknij() {
            const id = otwarty.value && otwarty.value.id;
            otwarty.value = null;
            history.replaceState(null, '', location.pathname + location.search);
            nextTick(() => { const k = document.getElementById('karta-' + id); if (k) k.focus({ preventScroll: false }); });
        }
        function wybierzRok(r) {
            rok.value = r;
            nextTick(() => document.getElementById('muz-galeria').scrollIntoView({ behavior: 'smooth', block: 'start' }));
        }
        function fragment(e) {
            const fraza = szukaj.value.trim();
            if (!fraza || !e.tekst) return null;
            const i = normalizuj(e.tekst).indexOf(normalizuj(fraza));
            if (i < 0) return null;
            const od = Math.max(0, i - 50);
            return { przed: (od ? '…' : '') + e.tekst.slice(od, i), traf: e.tekst.slice(i, i + fraza.length), po: e.tekst.slice(i + fraza.length, i + fraza.length + 70) + '…' };
        }

        onMounted(() => { zHasha(); window.addEventListener('hashchange', zHasha); });

        // 1 dokument, 2-4 dokumenty, 5-21 dokumentów, 22-24 dokumenty...
        function odmiana(n) {
            if (n === 1) return 'dokument';
            const j = n % 10, d = n % 100;
            return j >= 2 && j <= 4 && (d < 12 || d > 14) ? 'dokumenty' : 'dokumentów';
        }

        return { odmiana, eksponaty, lata, statystyki, rok, szukaj, otwarty, grupy, widoczne, poprzedni, nastepny, otworz, zamknij, wybierzRok, fragment };
    },
    template: `
        <section class="muz-wejscie">
            <div class="container">
                <div class="muz-wejscie-uklad">
                    <div>
                        <span class="osp-etykieta">Archiwum jednostki</span>
                        <h2>Historia spisana ręką strażaków</h2>
                        <p class="muz-lead">Jesień 1945 roku. Świerzawa nazywa się jeszcze <strong>Szunów</strong>, a w świetlicy stołówki miejskiej mieszkańcy zakładają Ochotniczą Straż Pożarną. Od tego dnia każde zebranie trafia do księgi protokołów.</p>
                        <p>Skanujemy te księgi rok po roku. Każdy protokół możesz obejrzeć w oryginale, przybliżyć pismo, przeczytać przepisaną wersję albo włączyć czytanie na głos.</p>
                    </div>
                    <div class="muz-liczby">
                        <div><licznik :do="statystyki.eksponatow"></licznik><span>dokumentów w muzeum</span></div>
                        <div><licznik :do="statystyki.stron"></licznik><span>zeskanowanych stron</span></div>
                        <div><strong>{{ statystyki.od }}</strong><span>pierwszy wpis w księdze</span></div>
                        <div><strong>{{ statystyki.do }}</strong><span>ostatni zeskanowany rok</span></div>
                    </div>
                </div>
            </div>
        </section>

        <div class="muz-pasek-lat">
            <div class="container">
                <nav class="muz-lata" aria-label="Lata">
                    <button type="button" :class="{ aktywny: !rok }" @click="wybierzRok(null)">Wszystkie</button>
                    <button v-for="l in lata" :key="l.rok" type="button" :class="{ aktywny: rok === l.rok }" @click="wybierzRok(l.rok)">
                        {{ l.rok }} <small>{{ l.liczba }}</small>
                    </button>
                    <span class="muz-lata-wkrotce" title="Kolejne księgi są skanowane"><i class="fas fa-ellipsis"></i> {{ statystyki.do + 1 }}…</span>
                </nav>
                <label class="muz-szukaj">
                    <i class="fas fa-magnifying-glass"></i>
                    <input v-model="szukaj" type="search" placeholder="Szukaj w protokołach – nazwiska, miejsca…" aria-label="Szukaj w protokołach">
                </label>
            </div>
        </div>

        <section class="osp-sekcja muz-galeria" id="muz-galeria">
            <div class="container">
                <transition-group name="muz-rok" tag="div">
                    <div v-for="g in grupy" :key="g.rok" class="muz-rok">
                        <div class="muz-rok-naglowek">
                            <span class="muz-rok-liczba">{{ g.rok }}</span>
                            <span class="muz-rok-opis">{{ g.eksponaty.length }} {{ odmiana(g.eksponaty.length) }}</span>
                        </div>
                        <transition-group name="muz-karta" tag="div" class="muz-gablota" appear>
                            <button v-for="(e, i) in g.eksponaty" :key="e.id" :id="'karta-' + e.id" type="button" class="muz-karta"
                                    :style="{ '--opoznienie': (i * 60) + 'ms', '--obrot': ((i % 3) - 1) * 1.2 + 'deg' }" @click="otworz(e)">
                                <span class="muz-karta-skan">
                                    <img :src="e.skany[0] && e.skany[0].miniatura" :alt="'Pierwsza strona – ' + e.etykieta" loading="lazy">
                                    <span class="muz-karta-strony" v-if="e.skany.length > 1"><i class="fas fa-copy"></i> {{ e.skany.length }} s.</span>
                                </span>
                                <span class="muz-karta-tresc">
                                    <span class="muz-karta-data">{{ e.etykieta }} · {{ e.dataSlownie }}</span>
                                    <strong>{{ e.tytul }}</strong>
                                    <span v-if="fragment(e)" class="muz-karta-fragment">{{ fragment(e).przed }}<mark>{{ fragment(e).traf }}</mark>{{ fragment(e).po }}</span>
                                    <span v-else class="muz-karta-opis">{{ e.opis }}</span>
                                    <span class="muz-karta-akcja">Otwórz w czytelni <i class="fas fa-arrow-right"></i></span>
                                </span>
                            </button>
                        </transition-group>
                    </div>
                </transition-group>

                <p v-if="!widoczne.length" class="muz-pusto"><i class="fas fa-box-open"></i> Nic nie znaleźliśmy. Spróbuj innego słowa albo wybierz „Wszystkie”.</p>

                <div class="muz-wkrotce" v-if="!szukaj">
                    <i class="fas fa-hourglass-half"></i>
                    <div>
                        <strong>Kolejne lata w przygotowaniu</strong>
                        <span>Księga z lat 1945–1947 nie jest jeszcze zamknięta. Następne protokoły pojawią się tutaj, gdy tylko je zeskanujemy i przepiszemy.</span>
                    </div>
                </div>
            </div>
        </section>

        <transition name="muz-czytelnia">
            <czytelnia v-if="otwarty" :eksponat="otwarty" :poprzedni="poprzedni" :nastepny="nastepny" @zamknij="zamknij" @otworz="otworz"></czytelnia>
        </transition>`,
};

createApp(App).mount('#muzeum');
