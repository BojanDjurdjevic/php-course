# Module 14 — Software Testing & PHPUnit

## Interview checkpoint — questions.md

> PHP Mastery · PHP 8.3+ · PHPUnit 12.5 · 15 pitanja · 18. decembar 2026.
>
> Namena: ponavljanje za tehnički intervju, priprema za šest praktičnih zadataka i kasniji prenos znanja na MiniStay.

Ovo nije nova lekcija niti zamena za originalnih 14 lekcija, dopunu 14.1 i `notes.md`. Svako pitanje sadrži smisao originalnog pitanja i potpitanja, sažetak tvog odgovora, korekcije i model odgovora za intervju. Formulacije su uređene radi ponavljanja: nisu doslovan transkript, jer potpuni originalni odgovori i sva tačna potpitanja nisu dostupni za svako pitanje. Ocene su zadržane iz checkpointa, bez naknadnog menjanja kriterijuma. Kod u ovom dokumentu je ilustrativan ili preuzet iz obrazaca kursa; nije ponovo izvršavan u tvom lokalnom projektu.

## Kako koristiti dokument

- Najpre pokušaj da odgovoriš sam, pa pročitaj korekcije i model odgovora.
- **Prioritet A**: oblasti koje posebno treba povezati kroz praksu — pitanja 3, 8, 9, 10, 11, 14 i 15. Posebno 8–10 i razlika između lekcija 10 i 11.
- **Prioritet B**: nijanse i preciznost terminologije — pitanja 1, 5, 6, 7, 12 i 13.
- **Prioritet C**: dobro usvojene osnove — pitanja 2 i 4. Ponavljati, ali ne trošiti nesrazmerno vreme na definicije.

Prioriteti su preporuka za narednu praksu, a ne nova ocena. Visoka teorijska ocena ne znači da je praktična primena već automatizovana u načinu razmišljanja.

## Sadržaj i rezultat

| # | Tema | Ocena | Prioritet |
|---:|---|---:|:---:|
| 1 | Software Testing Fundamentals | 9.0 | B |
| 2 | Levels of Software Testing | 9.8 | C |
| 3 | Assertions & Exception Testing | 8.5 | A |
| 4 | Test Lifecycle, Fixtures & Test Isolation | 9.8 | C |
| 5 | Data Providers, Edge Cases & Boundary Testing | 9.4 | B |
| 6 | Testable Code, DI & Interfaces | 9.3 | B |
| 7 | Test Doubles | 9.8 | B |
| 8 | Database Integration Testing | 9.5 | A |
| 9 | Transaction Ownership & Service Testing | 10.0 | A |
| 10 | HTTP & Functional Testing | 9.2 | A |
| 11 | Authentication, Authorization & Security Testing | 9.5 | A |
| 12 | Test-Driven Development | 9.4 | B |
| 13 | Code Coverage | 9.7 | B |
| 14 | Regression & Mutation Testing | 9.0 | A |
| 15 | Testing Strategy & Best Practices | 9.5 | A |
| | **Ukupno** | **141.4 / 150** | |
| | **Prosek** | **9.43 / 10** | |
| | **Uspešnost** | **94.27%** | |

Na kraju dokumenta nalazi se poseban praktični podsetnik: **Lesson 10 vs. Lesson 11 — od repository testa do poslovnog procesa**, kao i mapa za povratak na MiniStay. To je centralni deo za sledeću etapu, iako je pitanje 9 ocenjeno sa 10/10.

---

## 1. Software Testing Fundamentals — 9/10

### Pitanje i potpitanja

Šta je automatizovano testiranje softvera, koja je njegova osnovna svrha i koje prednosti ima u odnosu na manuelno testiranje? Da li svi zeleni testovi garantuju odsustvo grešaka? Da li automatizacija zamenjuje manuelne provere? Kako test otkriva regresiju?

### Tvoj odgovor — sažetak

Testiranje je prikupljanje dokaza o ponašanju programa. Automatizovani test je izvršiv primer očekivanog ponašanja, ne garancija da bugovi ne postoje. Kod priprema ulaz, izvršava operaciju i proverava rezultat; test služi kao dokumentacija ugovora i može se ponavljati nakon izmena. Manuelni testovi su korisni za UX i ne mogu se uvek zameniti automatizacijom. Naveo si primer promene `<=` u `<` i rekao da test koji stalno prolazi najčešće nije koristan.

### Korekcije

- **Test koji godinama prolazi može biti veoma vredan.** Problem nije zelen rezultat, nego test koji ostaje zelen i kada je ugovor prekršen.
- Manuelno testiranje nije ograničeno na browser: može uključiti CLI, HTTP klijent, SQL, pregled logova i istraživanje sistema.
- Regresija je ranije ispravno ponašanje pokvareno izmenom, ne samo refaktorisanjem.

### Model odgovora

Automatizovani test izvršava definisan scenario i samostalno poredi stvarni ishod sa očekivanjem. Pruža brz, ponovljiv feedback, dokumentuje ugovor i pomaže otkrivanju regresija. Zeleni testovi potvrđuju proverene scenarije, ali ne dokazuju odsustvo svih bugova. Manuelno i automatizovano testiranje se dopunjuju. Kvalitet testa zavisi od toga da li ume da otkrije relevantno kršenje ugovora.

---

## 2. Levels of Software Testing — 9.8/10

### Pitanje i potpitanja

Objasni Unit, Integration, Functional i End-to-End testiranje. Da li Unit test mora testirati tačno jednu klasu ili metodu? Gde pripadaju `TokenExpiryTest` i `PdoUserRepositoryTest`? Da li je svaki HTTP test E2E? Zašto ne testiramo sve kroz browser?

### Tvoj odgovor — sažetak

Unit proverava malu izolovanu jedinicu ponašanja, bez stvarne mreže ili baze. Integration proverava saradnju komponenti i stvarnu infrastrukturu, npr. SQL, constraints i rollback. Functional proverava funkcionalni ugovor, npr. nevalidan POST ne kreira rezervaciju. E2E proverava širi tok, od izbora hotela do potvrde rezervacije. Razumeš da HTTP ne znači automatski E2E i da uži testovi brže lokalizuju grešku.

### Korekcije i nijanse

| Nivo | Šta želimo da dokažemo | Primer |
|---|---|---|
| Unit | Poslovno pravilo u kontrolisanim uslovima | `GuestCapacity`, `TokenExpiry` |
| Integration | Saradnja sa stvarnom infrastrukturom ili među komponentama | Repository + MySQL; servisna transakcija |
| Functional | Ugovor funkcionalnosti iz perspektive pozivaoca | HTTP zahtev, status, telo, poslovni efekat |
| E2E | Kritičan tok kroz povezani sistem | Browser → rezervacija → potvrda |

- Unit može obuhvatiti nekoliko malih realnih objekata, npr. validator + `TokenExpiry` + `FrozenClock`.
- Functional opisuje nameru, E2E širinu. Kategorije se mogu preklapati.
- Testing Pyramid je smernica, ne obavezna kvota. MiniStay ima mnogo pravila čija ispravnost zavisi od MySQL-a.
- Razlikuj rollback kao **cleanup** (lekcija 10) od rollback-a kao **ponašanja koje testiramo** (lekcija 11).

### Model odgovora

Nivo biram prema dokazu koji mi treba. Unit testovi brzo proveravaju izolovana pravila; Integration potvrđuje stvarne granice poput SQL-a i transakcija; Functional proverava javni ugovor funkcionalnosti; E2E potvrđuje da ključni korisnički tok radi kroz povezani sistem. Širi testovi su često sporiji i teži za dijagnostiku, pa ih koristim selektivno.

---

## 3. Assertions & Exception Testing — 8.5/10

### Pitanje i potpitanja

Čemu služe assertions? Kako se razlikuju `assertSame()` i `assertEquals()`? Da li test mora imati samo jedan assertion? Gde se postavlja `expectException()`? Kada koristimo `try/catch` sa `self::fail()` i zašto je opasno hvatati `Throwable` u testu?

### Tvoj odgovor — sažetak

Assertion poredi očekivani i stvarni ishod. `assertSame()` proverava tip i vrednost, dok si `assertEquals()` opisao kao PHP `==`. Više assertions je opravdano kada proveravamo više ishoda istog scenarija. Rekao si da se `expectException()` postavlja neposredno pre assertion-a. Prepoznao si potrebu za `try/catch` kada proveravamo i druge invarijante, kao i rizik preširokog `Throwable` catch-a.

### Najvažnije korekcije

**1. `expectException()` ide neposredno pre Act koraka koji treba da baci izuzetak, ne pre assertion-a.**

```php
public function testRejectsZeroCapacity(): void
{
    $service = new GuestCapacity(); // Arrange

    $this->expectException(InvalidArgumentException::class);
    $service->accepts(1, 0); // Act
}
```

Ako se isti tip izuzetka dogodi u Arrange delu nakon prerano postavljenog očekivanja, test može pogrešno proći. Posle očekivanog throw-a ostatak metode se ne izvršava.

**2. `assertEquals()` nije prosto sinonim za `==`.** PHPUnit koristi svoje mehanizme poređenja. `assertSame()` je dobar za stroge skalarne vrednosti i tipove; za objekte proverava identitet instance. Dva različita objekta datuma mogu predstavljati isto vreme, a da nisu ista instanca.

**3. Kada moraš proveriti stanje nakon izuzetka, koristi precizan catch.**

```php
try {
    $service->reserve($stockId, $duplicateKey);
    self::fail('Expected duplicate order key.');
} catch (PDOException $e) {
    self::assertSame('23000', (string) $e->getCode());
    self::assertSame(1062, (int) ($e->errorInfo[1] ?? 0));
}

// Tek sada proveri committed stanje i zatvaranje transakcije.
self::assertFalse($pdo->inTransaction());
```

Ovo je fragment iz konteksta lekcije 11; `$service`, `$stockId`, `$duplicateKey` i `$pdo` moraju biti prethodno pripremljeni. SQLSTATE `23000` obuhvata više integrity grešaka; MySQL 1062 precizira duplicate key. Kontrolisan fixture treba da izoluje baš očekivani konflikt.

**4. Ne hvataj proizvoljan `Throwable` samo da bi test prošao.** Tako možeš uhvatiti i PHPUnit assertion failure, uključujući sopstveni `self::fail()`. U produkcijskom servisu `catch (Throwable $e)` može biti ispravan radi rollback-a, ako se originalni izuzetak ponovo baci. To nije ista namena kao catch u testu.

### Model odgovora

Assertion biram prema ugovoru i željenoj dijagnostici. Jedan scenario može imati više assertions, npr. rezervacija postoji, dostupnost je smanjena i transakcija zatvorena. Za jednostavno očekivanje izuzetka koristim `expectException()` posle Arrange dela. Kada moram proveriti i stanje nakon greške, koristim precizan `try/catch`, `self::fail()` ako izuzetak izostane, i dodatne assertions nakon catch-a.

---

## 4. Test Lifecycle, Fixtures & Test Isolation — 9.8/10

### Pitanje i potpitanja

Šta je fixture? Kada se izvršavaju `setUp()` i `tearDown()`? Koliko puta za pet test metoda? Da li se cleanup radi i nakon assertion failure-a? Zašto izbegavamo međuzavisnost testova? Čemu služi `setUpBeforeClass()`? Da li sav Arrange treba centralizovati?

### Tvoj odgovor — sažetak

Fixture je poznato početno stanje: objekat, fajl, DB red ili drugi podatak. Svaki test i dataset dobija zasebnu instancu test klase. `setUp()` priprema, `tearDown()` čisti. Skupa infrastruktura ponekad se može deliti, ali promenljivo stanje treba izolovati. Preterana centralizacija skriva uzrok očekivanog rezultata i usporava testove.

### Korekcije

- Pet običnih test metoda znači pet poziva oba instance hook-a. Ako se dodatna parametrizovana metoda izvršava za tri dataseta, to je ukupno osam izvršavanja.
- `tearDown()` se u normalnom PHPUnit lifecycle-u izvršava i nakon assertion failure-a; ne može garantovati cleanup nakon nasilnog prekida procesa.
- `setUpBeforeClass()` je statički class hook. PDO konekcija nije nepromenljiv resurs: ima sesijsku vremensku zonu, izolacioni nivo, transakciju i drugo stanje. Deljenje zahteva reset i disciplinu.
- DDL pripremi izvan test transakcije, kroz kontrolisanu inicijalizaciju šeme.
- DRY je koristan dok ne naruši čitljivost scenarija.

### Model odgovora

Fixture obezbeđuje poznato početno stanje. `setUp()` priprema zajedničke podatke za svako izvršavanje, a `tearDown()` uklanja njegove efekte. Testovi treba da budu nezavisni od redosleda. Skupu inicijalizaciju mogu deliti kada ne ugrožava izolaciju. U DB testu biram cleanup prema tome ko upravlja transakcijom, ne prema navici.

---

## 5. Data Providers, Edge Cases & Boundary Testing — 9.4/10

### Pitanje i potpitanja

Kada koristiti Data Provider? Zašto je `public static` i vraća `iterable`? Kako se razlikuju `yield` i `return` niza? Može li provider koristiti fixture iz `setUp()`? Koja je razlika između edge i boundary slučajeva? Koje vrednosti proveravamo za kapacitet 6? Zašto expected ne računamo istom logikom kao produkcioni kod?

### Tvoj odgovor — sažetak

Provider smanjuje dupliranje kada je postupak isti, a ulazi i očekivanja se razlikuju. Znaš da se izvršava pre `setUp()`. Dobro si naveo granice 0/1 i 6/7, istek tokena i DST primer otkazivanja (47 stvarnih sati umesto 48). Expected treba odrediti nezavisno. Razliku između `yield` i niza opisao si kao skoro nikakvu.

### Korekcije

- `yield` vraća generator i omogućava postepeno generisanje vrednosti; niz se formira unapred. PHPUnit prikuplja datasete pre izvršavanja testova, pa provider nije način da se naizmenično izvršavaju fixture i test.
- Boundary je posebna vrsta edge case-a: prelaz između validnog i nevalidnog ponašanja. Edge case obuhvata i prestupnu godinu, DST, nedostajući inventory, konflikt ili ponovljeni zahtev.
- Expected može biti konstanta ili nezavisno izvedena vrednost; ne sme biti samo kopija algoritma SUT-a.

```php
public static function guestCases(): iterable
{
    yield 'negative' => [-1, 6, false];
    yield 'zero' => [0, 6, false];
    yield 'minimum' => [1, 6, true];
    yield 'middle' => [3, 6, true];
    yield 'maximum' => [6, 6, true];
    yield 'above' => [7, 6, false];
    yield 'single' => [1, 1, true];
}
```

Nevalidan kapacitet (`capacity = 0`) ima poseban scenario za exception, jer nije isti ugovor kao običan `false` rezultat.

### Model odgovora

Data Provider koristim za više varijanti istog postupka. Provider je statički i nezavisan od fixture-a; svaki dataset ima sopstveni test lifecycle. Biram reprezentativne ulaze i granične vrednosti, sa nezavisno utvrđenim očekivanjima. Različite tokove ili efekte radije odvajam u posebne testove.

---

## 6. Testable Code, Dependency Injection & Interfaces — 9.3/10

### Pitanje i potpitanja

Šta kod čini testabilnim? Zašto su stvarno vreme, globalno stanje i samostalno kreiranje PDO konekcije problem? Objasni `Clock`, `SystemClock`, `FrozenClock`, DI i DIP. Da li svaka klasa mora imati interfejs? Šta je deterministički test?

### Tvoj odgovor — sažetak

Testabilan kod ima jasne ulaze, izlaze i kontrolisane zavisnosti. Clock ugovor omogućava da test koristi fiksno vreme. DI je prosleđivanje zavisnosti, DIP smer zavisnosti prema apstrakcijama. PDO treba proslediti repository-ju da bi konekcija i transakcija ostale pod kontrolom pozivaoca. Naveo si SQLite in-memory kao moguću test bazu, i objasnio izvore nedeterminizma: vreme, slučajnost, redosled, spoljni sistemi i vremenske zone.

### Korekcije

- DI ne zahteva interfejs; konkretan PDO je dobar primer prosleđene zavisnosti.
- `SystemClock` je produkcijska implementacija infrastrukturnog ugovora, `FrozenClock` kontrolisana test zamena.
- Nije zabranjeno koristiti `new` u klasi. Kreiranje jednostavnog DTO-a, value object-a ili fiksnog datuma ne predstavlja isti problem kao otvaranje mrežne konekcije ili čitanje stvarnog sata.
- **SQLite nije zamena za dokaz MySQL ponašanja.** SQL dijalekat, constraints, tipovi, zaključavanja, `FOR UPDATE`, izolacija i konkurentnost mogu se razlikovati. MiniStay DB integraciju testiramo na izolovanom MySQL-u.
- Nasumični fixture ID može biti koristan ako expected ne zavisi od njegove konkretne vrednosti. Determinizam podrazumeva iste relevantne uslove, ne apsolutno svako moguće okruženje.

### Model odgovora

Testabilnost postižem eksplicitnim ulazima, proverljivim izlazima i kontrolisanim spoljnim efektima. DI mi omogućava da prosledim stvarnu ili testnu zavisnost. Interfejs uvodim tamo gde predstavlja smislenu granicu, ne za svaku klasu. Koristim `FrozenClock` za vremenska pravila, a stvarni izolovani MySQL za ponašanje koje zavisi od MySQL-a.

---

## 7. Test Doubles — 9.8/10

### Pitanje i potpitanja

Šta je test double? Razlikuj dummy, stub, fake, spy i mock. Koju ulogu ima `FrozenClock`? State vs. behavior verification? `createStub()` vs. `createMock()`? Kako proveriti slanje emaila iz RegistrationService-a? Zašto izbegavati over-mocking i mock PDO kao dokaz ispravnosti SQL-a?

### Tvoj odgovor — sažetak

Test double zamenjuje saradnika SUT-a radi kontrole ili izolacije. Prepoznao si `FrozenClock` kao stub, objasnio fake, spy, mock i dummy. Razlikovao si proveru rezultata od provere interakcije. Mailer mock treba da potvrdi očekivani poziv i argumente. Upozorio si na krhke testove koji preslikavaju internu implementaciju i na to da mock PDO ne izvršava stvarni SQL.

### Korekcije

| Double | Namena |
|---|---|
| Dummy | Prosleđen, ali nije korišćen u scenariju |
| Stub | Daje kontrolisan odgovor ili izuzetak |
| Fake | Pojednostavljena funkcionalna implementacija |
| Spy | Beleži interakcije za naknadnu proveru |
| Mock | Proverava očekivane interakcije; može dati i odgovor |

Jedna ručno napisana klasa može igrati različite uloge zavisno od upotrebe. `createStub()` služi kontroli odgovora; `createMock()` kada je relevantno proveriti pozive. Broj mockova je signal za review, ne dokaz lošeg dizajna.

Provera da je token `string` nije dovoljna da potvrdi da je upotrebljiv: prazan string je takođe string. Proveri relevantni format, a kada testiraš izdavanje tokena i odnos poslatog tokena prema sačuvanom hash-u. Format ne dokazuje kriptografsku entropiju.

Mock PDO može pomoći u simulaciji rezultata ili greške, ali ne potvrđuje SQL sintaksu, constraints, stvarne tipove drivera ili zaključavanje. Seti se stvarne greške `HY093` iz lekcije 10, kada je nedostajao `WHERE email = ?`.

### Model odgovora

Test doubles koristim selektivno da kontrolišem saradnike i spoljni I/O. Stub mi daje predvidiv odgovor, mock potvrđuje značajnu interakciju, fake pruža pojednostavljeno ponašanje, spy beleži pozive, dummy samo popunjava zavisnost. Ne mockujem sve: stvarne male objekte koristim direktno, a SQL i transakcije proveravam integracionim testovima.

---

## 8. Database Integration Testing — 9.5/10

> Lekcija 10 — važna osnova, ali njen fixture obrazac nije univerzalan za Integration testove.

### Pitanje i potpitanja

Kako bezbedno testirati PDO repository na MySQL-u? Zašto odvojena baza i account, i zašto `APP_ENV=testing` nije dovoljan? Kako funkcionišu `setUp()`/`tearDown()` sa transakcijom? Šta vidi druga konekcija? Kako DDL i AUTO_INCREMENT utiču na test? Zašto jedinstven fixture email? Kako potvrditi duplicate key?

### Tvoj odgovor — sažetak

Predložio si izolovanu bazu `php_testing_test`, ograničen account i proveru stvarno izabrane baze. Test otvara transakciju, repository koristi isti PDO, a teardown radi rollback. Druga sesija u uobičajenim izolacionim nivoima ne vidi necommitovane podatke. Znaš da DDL može implicitno commitovati i da ID ne mora biti 1. Za duplicate email naveo si konkretan exception i kod greške. Kod nasumičnog emaila više si govorio o namernom duplikatu nego o izolaciji fixture-a.

### Korekcije i ključne razlike

- Testni server, odvojena baza, ograničene privilegije i guard `SELECT DATABASE()` zajedno čine zaštitu. Sam naziv baze ili `APP_ENV` nije dovoljan.
- Šemu priprema kontrolisani admin/migration korak. Runner ne treba DDL prava.
- Nasumičan jedinstveni email sprečava nenamerne konflikte sa zaostalim fixture-ima i paralelnim testovima. Za duplicate scenario namerno koristiš isti email dvaput.
- MySQL `REPEATABLE READ` može zadržati raniji snapshot i nakon tuđeg commit-a. Sveža observer konekcija u autocommit režimu je pogodnija za proveru committed stanja.
- AUTO_INCREMENT vrednosti nisu obećanje da nema praznina; rollback ne vraća nužno brojač.
- `23000` nije samo duplicate key; MySQL 1062 je precizniji. I dalje kontroliši koji constraint i fixture izazivaju konflikt.

### Model odgovora

Repository test izvršava pravi SQL u izolovanoj MySQL bazi. Kada repository ne upravlja transakcijom, test može otvoriti transakciju u `setUp()`, proslediti isti PDO, proveriti rezultate i uraditi rollback u `tearDown()`. Time dobijam brzu izolaciju bez trajnih fixture redova. Ne koristim taj obrazac ako SUT sam otvara ili commit-uje transakciju ili ako fixture mora biti vidljiv drugoj sesiji.

**Podsetnik:** u lekciji 10 rollback služi testnoj izolaciji. On nije dokaz da servis pravilno radi rollback.

---

## 9. Transaction Ownership & Service Testing — 10/10

> Lekcija 11 — najvažniji praktični prioritet, bez obzira na odličnu teorijsku ocenu.

### Pitanje i potpitanja

Šta proverava service test? Zašto ne otvaramo testnu transakciju oko servisa koji sam upravlja transakcijom? Kako pripremamo i čistimo fixture? Kako izazvati grešku posle prve uspešne operacije? Zašto nezavisni observer i `inTransaction()`? Da li dva uzastopna zahteva dokazuju concurrency? Kako bi proverio MiniStay Booking Engine?

### Tvoj odgovor — sažetak

Service test proverava poslovni proces i atomicity: sve operacije uspevaju zajedno ili se zajedno poništavaju. Objasnio si da servis poseduje transakciju, pa fixture nastaje u autocommit-u i briše se ciljano, child pre parent reda. Predložio si unapred upisan order sa istim ključem da insert padne nakon smanjenja zalihe. Razumeš da observer potvrđuje committed stanje, ali da je potreban i `inTransaction()` jer otvorena transakcija može ostati neprimećena. Razlikovao si uzastopne od konkurentnih zahteva, i naveo nezavisne sesije, kontrolisano preklapanje, timeout i cleanup.

### Zašto je odgovor odličan, a ipak treba vežbati?

Ovde si teorijski tačno odgovorio na sve. Kasnije si u pitanjima 10 i 15 ponovo pokazao sklonost ka obrascu lekcije 10. To je znak da izbor fixture strategije još treba učvrstiti u praksi. Nije potrebno ponovo učiti definiciju atomicity; potrebno je prepoznati transakcionu granicu pre pisanja `setUp()`.

### Korekcije i najvažniji dokaz

- `setUp()` ne otvara dodatnu transakciju. PDO nema obične ugnježdene transakcije; naš `StockReservationService` izričito odbija već otvorenu transakciju.
- Sve operacije jednog use case-a koriste isti PDO. Druga konekcija je observer ili nezavisni učesnik, ne zamena za zajedničku servisnu transakciju.
- Observer sam nije dovoljan. Ako servis zaboravi rollback, observer može i dalje videti staro committed stanje. Proveri da servisna konekcija nema otvorenu transakciju **pre** cleanup-a.
- `tearDown()` prvo rollback-uje eventualno zaostalu otvorenu transakciju, pa ciljano briše fixture redove. To štiti sledeće testove, ali ne sme sakriti grešku servisa.
- Namerni duplicate key fixture iz lekcije 11 nije validan poslovni tok, već kontrolisano izazivanje greške. Ne predstavlja punu idempotency implementaciju.
- Sekvencijalno iscrpljenje zalihe nije race condition test.

### Model odgovora

Service test proverava stvarni poslovni ishod i transakcionu granicu. Ako servis sam upravlja transakcijom, pripremam committed fixture, pozivam servis bez spoljne test transakcije, a rezultat proveravam nezavisnom konekcijom i stanjem servisne transakcije. U failure scenariju izazivam grešku nakon prve izmene i potvrđujem da su svi efekti poništeni. Za concurrency koristim nezavisne radnike i konekcije, kontrolisano preklapanje i završne invarijante. Cleanup je odvojen od dokaza ispravnosti.

Detaljan praktični podsetnik i mapa dokaza nalaze se u dodatku na kraju dokumenta.

---

## 10. HTTP & Functional Testing — 9.2/10

### Pitanje i potpitanja

Šta proveravamo kod HTTP endpointa osim status koda? Kako testirati nevalidan POST rezervacije? Da li je direktan poziv kontrolera isto što i HTTP test? Koje scenarije treba obuhvatiti kod JSON zahteva? Kako potvrditi uspešno kreiranje i persistence?

### Tvoj odgovor — sažetak

Naveo si method/path, status, headers, body, validation i auth. Razlikovao si direktan controller poziv od prolaska kroz routing, middleware, parsing i emitovanje odgovora. Predložio si 201 za uspešno kreiranje, 422 za validacionu grešku, 400 za malformed JSON, 405/415 za pogrešan metod i tip sadržaja. U primeru si proveravao broj redova pre i posle, ID iz odgovora, `Location`, broj noćenja i stvarni SQL SELECT. Međutim, pretpostavio si testnu transakciju i isti PDO i za booking endpoint, i da drugi identičan zahtev nužno vraća 409.

### Najvažnije korekcije

**1. Ne prenosi fixture iz lekcije 10 automatski na HTTP booking test.**

Ako `BookingService` sam otvara i commit-uje transakciju, spoljni `beginTransaction()` može izazvati grešku. Ako pravi HTTP zahtev ide u drugi PHP proces, test i aplikacija ne dele isti PDO. Fixture mora biti committed i dostupan aplikaciji, a cleanup ciljan. In-process functional test može deliti zavisnosti, ali ni tada ne sme narušiti servisnu transakcionu granicu.

**2. Status i broj redova nisu dovoljan dokaz.**

Kod uspešne rezervacije proveri identitet kreiranog reda, relevantne snapshot vrednosti, broj noćenja i dostupnost za sve relevantne datume. Kod odbijene rezervacije proveri da nema neželjenog booking reda **i** da inventory nije delimično promenjen. Kod provere reda `fetch()` prvo potvrdi da red postoji; nemoj cast-om sakriti `false`.

**3. HTTP ugovor mora biti precizan.**

- `Location` proveri tačnom očekivanom vrednošću ako je deo ugovora; substring `/bookings/15` bi prošao i za `/bookings/150`. Nije svaki 201 odgovor obavezan da ima `Location`.
- 405 uključuje odgovarajući `Allow` header. 415, 400, 422 i 409 imaju različite razloge.
- Drugi identičan booking zahtev nije nužno konflikt: ako ima više slobodnih jedinica i nema pravila idempotency-ja, može biti validan. Za konflikt poslednje jedinice pripremi kapacitet 1.
- Koristi ID iz fixture-a, ne hardkodovan `room_id = 1`. Kontroliši vreme za buduće datume.
- MiniStay MVP prima `check_in` i `check_out`; `nights` se izvodi iz intervala, nije proizvoljan input.

### Model odgovora

HTTP test proverava javni ugovor: zahtev, status, relevantne headers, telo, autorizaciju i poslovne efekte. Direktan controller test ne potvrđuje routing i middleware. Za booking koristim committed fixture i stvarni izolovani MySQL kada želim dokaz persistence-a i transakcije. Pozitivan scenario potvrđuje rezervaciju i inventory; negativan scenario potvrđuje očekivanu grešku i odsustvo neželjenih efekata. Fixture strategiju prilagođavam tome gde se izvršava aplikacija i ko upravlja transakcijom.

---

## 11. Authentication, Authorization & Security Testing — 9.5/10

### Pitanje i potpitanja

Kako testirati login, neuspešnu autentifikaciju, autorizaciju nad tuđim resursom, CSRF, reset lozinke i remember-me? Razlika 401/403? Kako testirati istek, single-use i invalidaciju tokena? Koja su ograničenja automatizovanih security testova?

### Tvoj odgovor — sažetak

Naveo si nepoznatog korisnika, pogrešnu lozinku, disabled nalog, session efekte i `auth_version`. Dobro si opisao IDOR: korisnik A ne sme da čita ili menja rezervaciju korisnika B; testirati i liste, alternativne rute, mass assignment i stvarno stanje baze. Kod CSRF-a si obuhvatio pogrešan, prazan i token druge sesije, kao i cookie atribute. Kod resetovanja lozinke naveo si generičan odgovor, hash tokena, istek, jednokratnost, rate limit, paralelne pokušaje i invalidaciju remember-me tokena. Dobro si razumeo ograničenja testiranja i potrebu za dodatnim security proverama.

### Korekcije — preciznost i transakciona slika

**Login:** proveri `password_verify()` sa stvarnim hash-om, pravilo statusa i verifikacije naloga, regeneraciju session ID-a pri uspehu, odsustvo autentifikacije i neželjenog remember-me tokena pri neuspehu. Rehash i rate limit proveri prema ugovoru.

**401 i 403:** 401 znači da zahtev nema validne autentifikacione kredencijale; HTTP 401 odgovor uključuje odgovarajući `WWW-Authenticate` challenge. 403 znači da server odbija izvršenje, ne nužno da je korisnik autentifikovan. Aplikacija može koristiti dosledan 404 radi skrivanja postojanja resursa ili redirect za browser tok. Za IDOR je važan i pozitivan kontrolni scenario: vlasnik B može izvršiti dozvoljenu operaciju.

**CSRF:** token potvrđuje posedovanje odgovarajuće vrednosti, ne garantuje poreklo zahteva. XSS može ugroziti zaštitu. `session_regenerate_id(true)` zadržava session podatke i sam po sebi ne rotira CSRF token. HttpOnly ograničava JavaScript pristup cookie-ju, nije CSRF zaštita. SameSite i provera tokena su različiti slojevi. Test headera nije isto što i dokaz stvarnog browser ponašanja.

**Reset lozinke:** proveri tačnu granicu isteka (`expires_at <= now`), hash koji odgovara izdatom tokenu, single-use, invalidaciju prethodnog tokena i generičan odgovor. Najvažnije: promena password hash-a, povećanje `auth_version`, uklanjanje reset tokena i invalidacija remember-me tokena moraju po ugovoru činiti konzistentan poslovni proces. Ako jedna operacija padne, prethodne ne smeju ostati delimično primenjene.

**Remember-me i auth_version:** nije dovoljno dokazati da je brojač povećan u bazi. Potvrdi da prethodni token ili sesija više ne omogućava autentifikaciju na narednom zahtevu prema politici sistema. Drugi korisnici ne smeju biti pogođeni.

### Mapa nivoa testiranja

| Pravilo | Prikladan dokaz |
|---|---|
| Tačan istek tokena | Unit + FrozenClock |
| Podudaranje tokena i hash-a | Unit |
| Single-use i invalidacija tokena | Integration, po potrebi concurrency |
| Reset password + auth_version + brisanje tokena | Service Integration (lekcija 11) |
| A ne može pristupiti B-ovoj rezervaciji | Functional + provera baze |
| Session/cookie ponašanje kroz browser | Selektivni E2E |

### Model odgovora

Security testovi proveravaju pozitivne i negativne scenarije, granice i stvarne efekte. Izolovana pravila testiram unit testovima; transakcione procese kao reset lozinke integraciono na MySQL-u; autentifikaciju i autorizaciju na HTTP granici. Proveravam da neuspeh ne ostavi nekonzistentno stanje, da stari tokeni više ne rade i da korisnik ne može pristupiti tuđim resursima. Testovi su samo jedan sloj zaštite uz code review, statičku analizu, audit zavisnosti, bezbednu konfiguraciju i druge provere.

---

## 12. Test-Driven Development — 9.4/10

### Pitanje i potpitanja

Šta je TDD i kako radi Red–Green–Refactor? Zašto prvo proveriti pad? Šta znači minimalna implementacija? Šta se sme menjati u refactor fazi? Da li pišemo sve testove unapred? Kada je TDD koristan i da li je obavezan za kvalitet?

### Tvoj odgovor — sažetak

TDD vodi sledeću malu promenu koda. Red potvrđuje da test pada, Green uvodi najmanju razumnu implementaciju, Refactor poboljšava strukturu bez promene ponašanja. Naveo si `StayLength`, `diff()->days` i potrebu da se kasnije proveri redosled datuma. Razlikovao si test-first od kvaliteta testova i naglasio da TDD nije obavezan.

### Korekcije

- Ako očekujemo 3 noći, a dobijemo 0, to je validan Red ako je upravo to nedostajuće ponašanje. Sintaksna greška, pogrešan namespace ili pokvareni fixture nisu isti dokaz.
- Green treba da zadovolji novi i sve prethodne testove, bez nepotrebnog proširivanja funkcionalnosti.
- Refactor ne uvodi nova poslovna pravila. Ako dodajemo zabranu obrnutog intervala, to je sledeći Red–Green–Refactor ciklus. Refaktor samih testova je dozvoljen ako se ne oslabi dokaz.
- TDD je koristan kod jasnih ugovora i bug fix-eva; kod nepoznatog API-ja može prethoditi kratko istraživanje (spike).

### Model odgovora

TDD je iterativna tehnika razvoja: prvo napišem mali test željenog ponašanja i potvrdim očekivani pad, zatim uvedem minimalnu ispravnu implementaciju i proverim sve testove, pa po potrebi refaktorišem uz očuvanje ugovora. Novi zahtev je novi ciklus. Kvalitet testa ne zavisi samo od toga da li je napisan pre ili posle koda.

---

## 13. Code Coverage — 9.7/10

### Pitanje i potpitanja

Šta meri Code Coverage? Razlika line, branch i path coverage? Da li 100% znači sve scenarije? Da li 95% mora biti bolje od 75%? Uloga Xdebug-a i PCOV-a? Da li uvesti isti minimalni procenat za ceo projekat? Šta 100% line coverage govori o concurrency-u?

### Tvoj odgovor — sažetak

Coverage meri izvršeni kod, ne kvalitet provere. Dobro si objasnio zašto granica može ostati neproverena i uz pokrivenu liniju. Bio si nesiguran da li je 95% nužno bolje od 75%, ali si ispravno zaključio da nije. Precizno si razlikovao Xdebug i PCOV, objasnio rizik jurenja metrike i potrebu za risk-based pristupom. Za concurrency si rekao da je pouzdanost nepoznata, odnosno verovatno slaba bez konkurentnih testova.

### Korekcije

```php
if ($vip) {
    $discount += 10;
}
if ($longStay) {
    $discount += 5;
}
```

- Line coverage: izvršene merene linije; oba `if` uslova true mogu izvršiti oba tela.
- Branch coverage: različiti ishodi grana; true/true i false/false pokrivaju oba ishoda svakog uslova.
- Path coverage: kombinacije putanja; ovde true/true, true/false, false/true, false/false.

PCOV obezbeđuje line coverage; Xdebug uz odgovarajuću konfiguraciju podržava i branch/path. Coverage zahteva odgovarajući driver; PHPUnit može normalno izvršavati testove bez njega. Test bez assertion-a ili prepoznatog očekivanja može biti označen kao risky.

**95% nije nužno bolje od 75%.** Proceni koje su funkcionalnosti proverene i koliko su jaki assertions. Coverage prag može biti koristan kao zaštita od pada pokrivenosti, ali ne kao jedini kriterijum kvaliteta. Coverage izveštaj ne govori sam po sebi da li su testovi sekvencijalni ili konkurentni. Bez concurrency testa ponašanje je neprovereno, ne automatski loše.

### Model odgovora

Coverage koristim kao mapu potencijalno neproverenog koda. Line, branch i path coverage daju različite informacije o izvršavanju, ali ne potvrđuju sve ulaze, granice, assertions ili race conditions. Viši procenat nije automatski bolji. Za kritične poslovne procese tražim konkretne dokaze o ispravnosti, ne samo metriku.

---

## 14. Regression & Mutation Testing — 9/10

> Regression deo prvobitno 10/10; Mutation terminologija dopunjena lekcijom 14.1. Konačna ocena je iz ponovljenog pitanja, bez penalizacije za prvobitno neobrađenu materiju.

### Pitanje i potpitanja

Šta su Regression i Mutation Testing? Kako reprodukovati bug pre ispravke? Šta je mutant, a šta killed, survived i equivalent mutant? Koji `TokenExpiry` test otkriva promenu `<=` u `<`? Da li svaki preživeli mutant zahteva novi test? Koliki je Mutation Score za 68 od 80? Kako 100% coverage može imati 40% Mutation Score? Koji PHP alat koristimo i kada? Kako razlikovati regresiju od krhkog testa?

### Tvoj odgovor — sažetak

Regression si objasnio na `GuestCapacity`: dataset `maximum` pada kada se `<=` zameni sa `<`. Za nepokriven bug prvo pišeš test koji ga reprodukuje. Prvobitno si otvoreno rekao da nisi siguran u Mutation Testing; proverom lekcija utvrdili smo da terminologija nije sistematski obrađena. Nakon dopune si ispravno objasnio namernu promenu koda, tačan expiry test, rezultat 85%, razliku od coverage-a i Infection kao alat. Nisi potpuno definisao tri kategorije mutanata. Kod survived mutanta rekao si da može preživeti ako je „negde u sredini“, što si smatrao očekivanim. Ispravno si razlikovao regresiju od krhkog testa prema poslovnom ugovoru.

### Najvažnija korekcija — nije pitanje granice ili sredine

| Pojam | Značenje |
|---|---|
| Mutation | Namerno uvedena promena koda |
| Mutant | Izmenjena verzija koda |
| Killed | Relevantni test otkriva mutaciju i pada |
| Survived | Testovi su izvršeni, ali nisu otkrili mutaciju |
| Equivalent | Mutacija ne menja posmatrano ponašanje za dozvoljene ulaze |

```php
// Original
return $guests >= 1 && $guests <= $capacity;

// Mutant: menja poslovno ponašanje na maksimumu
return $guests >= 1 && $guests < $capacity;
```

Ako proveravamo samo `accepts(3, 6)`, mutant preživljava. To nije razlog da ga smatramo bezazlenim. `accepts(6, 6)` treba da vrati `true`, pa odgovarajući test otkriva grešku.

Nasuprot tome, za `int $guests` izrazi `$guests >= 1` i `$guests > 0` su ekvivalentni. Nema smisla pisati test koji ih razlikuje. Preživele mutante analiziramo prema poslovnom ugovoru i riziku; ne dodajemo test mehanički za svakog.

### TokenExpiry i metrike

`testTokenExpiresExactlyAtDeadline()` treba da padne kada `$expiresAt <= $now` postane `$expiresAt < $now`, jer jednakost više ne označava istek. Test pre i posle granice može ostati zelen.

Pojednostavljeni Mutation Score = 68 / 80 × 100 = **85%** (bez ekvivalentnih mutanata, timeouta i grešaka). Stvarni alati imaju dodatne kategorije i pravila obračuna. Coverage meri izvršavanje; Mutation Score sposobnost otkrivanja generisanih promena. Infection je PHP mutation testing alat; dodatna pokretanja imaju cenu, pa ga možemo usmeriti na kritične komponente ili periodične provere. Nismo ga praktično pokretali u ovom modulu.

### Model odgovora

Regression test štiti ranije ispravno ponašanje; za novi bug najpre napišem reprodukciju, potvrdim očekivani pad i zatim ispravim kod. Mutation Testing procenjuje snagu postojećih testova namernim malim promenama implementacije. Killed mutant je otkriven, survived nije, a equivalent mutant ne menja ponašanje. Preživeli mutant analiziram pre dodavanja testa. Za razliku od coverage-a, mutation testing meri detekciju generisanih promena, ne samo izvršavanje koda. U PHP-u se može automatizovati Infection-om.

---

## 15. Testing Strategy & Best Practices — 9.5/10

### Pitanje i potpitanja

Kako organizovati testiranje MiniStay-a od razvoja do produkcije uz balans pouzdanosti, brzine i održavanja? Rasporedi nivoe testiranja, prioritizuj rizike, objasni flaky testove i osobine dobrih testova, strategiju izvršavanja, CI/CD, uvođenje testova u legacy aplikaciju sa 50.000 linija i kriterijume spremnosti za produkciju.

### Tvoj odgovor — sažetak

1. Predložio si piramidu sa mnogo unit testova, manje integration/functional i malo E2E. Dobro si rasporedio domenska pravila, repository, constraints i autentifikaciju, ali si stvarnu bazu kod poslovnih servisa opisao kao povremenu opciju, a E2E kao uglavnom frontend.
2. Prioritet si zasnovao na riziku (šteta × verovatnoća). Izdvojio si overbooking, cenu i snapshot, IDOR, reset/remember-me/auth_version, cancellation, validaciju i pretragu.
3. Flaky test opisao si kao nestabilan test koji narušava poverenje. Naveo si vreme, stanje, redosled, slučajnost, AUTO_INCREMENT, SQL redosled, concurrency, spoljne sisteme i razlike okruženja.
4. Kvalitetan test je izolovan, čitljiv, brz, proverava ponašanje i granice, ima jasan failure i može dokazano pasti. Predložio si konkretne expected vrednosti, helper-e i izbegavanje logike u testu.
5. Predložio si pojedinačne testove tokom rada, suite pre commit-a, šire provere pre PR-a/merge-a, nightly skupe provere, staging i produkcijski smoke.
6. Za CI/CD naveo si stvarni MySQL i migracije, fail-fast, Composer cache, blokiranje merge/deploy-a, izveštaje, reprodukciju i popravku uzroka, dokumentovan karantin za flaky test i automatski rollback nakon neuspelog smoke testa. Jasno si rekao da je to teorijsko znanje iz dodatnog učenja, ne praktično iskustvo.
7. Za legacy kod predložio si infrastrukturu, regression test za svaki bug, characterization testove pre refaktora, risk-based i outside-in pristup, postepeno uvođenje seams, diff coverage i PHPStan baseline. Testiranje raste uz razvoj, ne kao višemesečni prekid rada.
8. Za produkciju si tražio dokaze o poslovnim pravilima, granicama, negativnim scenarijima, bazi, concurrency-u, stabilnosti, code review-u, CI-u, staging-u, logovanju, rollback-u i monitoringu. Naglasio si da ovakav proces još nisi samostalno primenjivao na svojim aplikacijama.

### Korekcije po oblastima

| Oblast | Šta treba učvrstiti |
|---|---|
| Nivoi testiranja | `BookingService` i `CancellationService` zahtevaju stvarni MySQL dokaz atomicity-ja; E2E je kompletan tok, ne samo frontend. |
| Rizik | U MVP-u nema naplate; testiramo obračun i snapshot. Cancellation vraća dostupnost za relevantna nezapočeta noćenja. |
| Flaky | Ne rešavaj ponavljanjem do zelenog. Reprodukuj, izoluj uzrok, popravi fixture, sat, sinhronizaciju ili produkcijski bug. |
| Kvalitet testa | Petlje/helperi i nezavisno izvedeni expected mogu biti opravdani. Brzina zavisi od nivoa; ne žrtvuj važan dokaz radi brzine. |
| Izvršavanje | Kritični, stabilni concurrency testovi i pre merge-a; intenzivna ponavljanja mogu biti nightly. |
| CI/CD | Merge blokiraju konfigurisani required checks i branch protection, ne sam crven status. Artefakti ne smeju otkriti tajne. |
| Rollback deploy-a | Automatsko vraćanje stare verzije nije uvek bezbedno zbog migracija i kompatibilnosti podataka. Potreban plan rollback/roll-forward. |
| Legacy | Characterization test opisuje postojeće ponašanje, ne potvrđuje da je ono ispravno. Pragovi i baseline su pomoć, ne zamena za procenu rizika. |
| Produkcija | Neuspeh može legitimno zapisati audit/rate-limit događaj. Visok Mutation Score nije univerzalan uslov. Preklapanje rezervacija nije samo po sebi overbooking. |

FIRST: Fast, Independent, Repeatable, Self-validating, Timely. To su korisne osobine, ne zahtev da svaki DB ili E2E test traje milisekunde.

### Model odgovora

Strategiju zasnivam na riziku i vrsti dokaza. Unit testovi pokrivaju izolovana pravila; integration testovi proveravaju MySQL, servisne transakcije i concurrency; functional testovi javni HTTP ugovor i autorizaciju; nekoliko E2E testova najvažnije korisničke tokove. Jeftine provere pokrećem često, a kritične provere moraju biti deo obaveznih CI kontrola. Sporije analize mogu biti periodične. Flaky rezultate istražujem umesto ignorisanja. Legacy kod štitim postepeno, characterization i regression testovima oko rizičnih izmena. Spremnost za produkciju procenjujem prema dokazima o poslovnom ponašanju, stabilnosti, bezbednosti, review-u i operativnom planu, ne samo prema coverage procentu. CI/CD i produkcijske procedure ovde opisujem kao teorijski pristup, ne kao već implementiran MiniStay pipeline.

---
# Praktični dodatak — Lesson 10 vs. Lesson 11

> Ovo je dopuna za ponavljanje, ne nova osnovna lekcija i ne rešenje nekog od šest predstojećih zadataka. Zasniva se na originalnim lekcijama 10 i 11. Posebno je prilagođena tvojoj napomeni da ti se pri pomisli na Integration test spontano vraća obrazac iz lekcije 10, iako ćemo u MiniStay-u često morati da primenimo obrazac iz lekcije 11.

## A. Jedno pitanje koje menja ceo test

Pre nego što napišeš `setUp()`, pitaj se:

**Ko poseduje transakciju — test, servis ili spoljašnji pozivalac?**

Nemoj početi od pitanja „Da li je ovo Integration test?“. I repository test i service test jesu integration testovi kada koriste stvarni MySQL. Razlikuju se po tome šta treba dokazati i ko upravlja transakcionom granicom.

| | Lesson 10 — Repository | Lesson 11 — Service |
|---|---|---|
| SUT | `PdoUserRepository` | `StockReservationService` |
| Predmet dokaza | SQL, mapiranje, constraints | Poslovni proces, atomicity, commit/rollback |
| Vlasnik transakcije u primeru | Test | Servis |
| `setUp()` | Otvara test transakciju | Priprema committed fixture bez spoljne transakcije |
| PDO | Isti PDO u testu i repository-ju | Isti PDO za sve servisne operacije; dodatni PDO za observer |
| Assertion | Rezultat upita na istoj konekciji | Poslovni efekti, committed stanje, zatvorena transakcija |
| `tearDown()` | Rollback test transakcije | Rollback eventualno zaostale transakcije, zatim ciljano brisanje fixture-a |
| Da li proveravamo produkcijski rollback? | Ne, rollback je mehanizam izolacije | Da, u failure scenariju |
| Dokazuje concurrency? | Ne | Ne bez posebnog testa sa stvarnim preklapanjem |

Ovo su dva konkretna obrasca iz kursa, ne pravilo da svaki repository test mora koristiti rollback ili da svaki servis mora posedovati transakciju. U drugoj arhitekturi transakcionu granicu može posedovati application service, transaction manager ili drugi pozivalac. Najpre pročitaj ugovor stvarnog SUT-a.

## B. Mentalni model lekcije 10

```text
Test / setUp()
    │
    ├── PDO A: BEGIN
    │
    ├── Repository koristi PDO A
    │       INSERT korisnika
    │       SELECT korisnika
    │
    ├── Test proverava rezultat na PDO A
    │
    └── tearDown(): ROLLBACK
```

Repository ne commit-uje. Test je vlasnik transakcije. Zato je moguće da vidi sopstvene necommitovane izmene, a da na kraju ukloni sve fixture redove rollback-om.

Sažet obrazac iz lekcije 10 (fragment test klase):

```php
protected function setUp(): void
{
    $this->pdo = TestDatabase::connect();
    $this->pdo->beginTransaction();
    $this->users = new PdoUserRepository($this->pdo);
    $this->email = bin2hex(random_bytes(12)) . '@example.test';
}

protected function tearDown(): void
{
    if ($this->pdo !== null && $this->pdo->inTransaction()) {
        $this->pdo->rollBack();
    }
    $this->pdo = null;
}
```

Šta ovde dokazujemo? Da repository ispravno upisuje, čita i mapira podatke, da constraint odbija duplikat i da stvarni MySQL izvršava upit. Šta ne dokazujemo? Da neki poslovni servis samostalno commit-uje ili rollback-uje kompletnu operaciju. Rollback u teardown-u radi PHPUnit test, a ne repository.

## C. Mentalni model lekcije 11

```text
Test / setUp()
    │
    ├── PDO A: INSERT fixture (autocommit)
    │
    ├── Service koristi PDO A
    │       BEGIN
    │       UPDATE stock
    │       INSERT order
    │       COMMIT ili ROLLBACK
    │
    ├── PDO B (observer): proverava committed stanje
    ├── PDO A: proveravamo da nema otvorene transakcije
    │
    └── tearDown(): eventualni rollback + ciljani DELETE
```

U našem `StockReservationService::reserve()` ugovor je eksplicitan: servis zahteva sopstvenu transakciju. Na početku proverava `inTransaction()`, zatim otvara transakciju, smanjuje dostupnost uslovnim UPDATE-om, kreira order i commit-uje. U slučaju greške rollback-uje i ponovo baca izuzetak.

Ako iz navike u `setUp()` napišeš `$this->pdo->beginTransaction()`, prekršio si ugovor SUT-a pre nego što si uopšte došao do poslovne operacije. To je tipična zamka koju ćemo izbegavati u MiniStay-u.

Sažet obrazac fixture-a iz lekcije 11:

```php
protected function setUp(): void
{
    $this->pdo = TestDatabase::connect();
    $id = bin2hex(random_bytes(16));
    $this->pdo->prepare(
        'INSERT INTO testing_stock (id, available) VALUES (?, 1)'
    )->execute([$id]);
    $this->stockId = $id;
    $this->service = new StockReservationService($this->pdo);
}

protected function tearDown(): void
{
    if ($this->pdo === null) {
        return;
    }
    if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
    }
    if ($this->stockId !== null) {
        $this->pdo->prepare(
            'DELETE FROM testing_orders WHERE stock_id = ?'
        )->execute([$this->stockId]);
        $this->pdo->prepare(
            'DELETE FROM testing_stock WHERE id = ?'
        )->execute([$this->stockId]);
    }
}
```

Ovo je fragment originalne test klase, ne samostalan fajl. Pretpostavlja izolovanu `php_testing_test` bazu, guard i ograničeni account iz lekcije 10, šemu iz lekcije 11, nullable PDO i stock ID svojstva i sve potrebne imports. Ne prenosi ove sandbox tabele u MiniStay. Ne pokreći generički DELETE/TRUNCATE na radnoj bazi.

## D. Tri odvojena dokaza iz StockReservationServiceTest

| Scenario | Arrange | Act | Assert pre cleanup-a |
|---|---|---|---|
| Uspešna rezervacija | Stock = 1, nema ordera | `reserve()` sa novim ključem | Observer: stock = 0, order count = 1; servisni PDO nema transakciju |
| Iscrpljena zaliha | Stock = 1 | Dva uzastopna poziva sa različitim ključevima | Drugi baca očekivani DomainException; stock = 0, order count = 1; nema otvorene transakcije |
| Insert pada posle UPDATE-a | Stock = 1, unapred upisan konfliktni order | `reserve()` sa istim ključem | PDOException 23000/1062; observer: stock = 1, order count = 1; nema otvorene transakcije |

Treći fixture je namerno nekonzistentan u poslovnom smislu (order postoji, stock nije prethodno smanjen). Njegova namena je da kontrolisano izazove DB grešku **nakon** prve izmene, ne da simulira validnu rezervaciju.

### Zašto observer nije dovoljan?

Pretpostavi da je servis zaboravio rollback nakon greške. PDO A je smanjio stock na 0, ali nije commit-ovao. PDO B u uobičajenom izolacionom režimu vidi staro committed stanje, stock = 1. Test koji proverava samo observer može proći, iako je transakcija ostala otvorena.

| Ishod | Observer stock | Observer orders | PDO A `inTransaction()` |
|---|---:|---:|---|
| Ispravan rollback | 1 | 1 | `false` |
| Rollback zaboravljen, transakcija još otvorena | 1 | 1 | `true` |
| Pogrešan commit delimičnog efekta | 0 | 1 | `false` |

Zato kombinujemo **committed poslovno stanje + zatvaranje servisne transakcije**. Nijedna provera sama nije dovoljna za sve prikazane kvarove. Observer treba da čita sveže committed stanje, ne zastareli snapshot prethodno otvorene transakcije.

`tearDown()` je poslednja zaštita od zagađenja sledećih testova. Assertion o zatvaranju transakcije mora se dogoditi pre njega. Ako proveriš tek posle cleanup-a, test može sakriti grešku koju je cleanup upravo popravio.

### Još jedna mala, ali važna zamka

```php
$value = $stmt->fetchColumn();
self::assertNotFalse($value);
return (int) $value;
```

Ako red ne postoji, `fetchColumn()` može vratiti `false`. Direktan `(int) false` daje `0`, pa bi assertion o praznom stock-u mogao lažno proći. Najpre potvrdi postojanje reda, pa normalizuj tip.

## E. Kada je potrebna druga PDO konekcija?

| Situacija | Šta koristiti |
|---|---|
| Repository upisuje i čita unutar test transakcije | Isti PDO |
| Booking i inventory moraju zajedno uspeti | Isti PDO za sve operacije iste servisne transakcije |
| Želiš dokaz da je servis commit-ovao | Sveža nezavisna observer konekcija |
| Želiš proveriti da je rollback zatvorio transakciju | Servisni PDO + observer |
| Želiš simulirati dva konkurentna zahteva | Dva nezavisna učesnika i PDO konekcije, committed fixture |
| HTTP aplikacija radi u zasebnom procesu | Aplikacija ima sopstvenu konekciju; fixture mora biti vidljiv preko commit-a |

Ista baza nije isto što i ista sesija. `TestDatabase::connect()` u sandbox-u pri svakom pozivu vraća novu nepersistentnu PDO konekciju. To je drugačije od instance MiniStay `Database` klase koja čuva svoju konekciju i vraća isti PDO pri ponovljenom pozivu nad istom instancom.

## F. Concurrency — nemoj pomešati sa observer-om

Lekcija 11 daje osnovu za razmišljanje o konkurentnosti, ali ne implementira kompletan multi-process test.

- Observer proverava vidljivost committed stanja. Ne konkuriše za istu rezervaciju.
- Dva uzastopna `reserve()` poziva proveravaju iscrpljivanje zalihe, ne preplitanje operacija.
- Dva istovremeno pokrenuta procesa nisu sama po sebi dokaz da je kritična sekcija zaista preklopljena. Potrebna je kontrolisana sinhronizacija i odgovarajući dokaz preklapanja.
- Za MiniStay želimo nezavisne učesnike, zajednički committed fixture, kontrolisano preklapanje, timeout, prikupljanje ishoda oba učesnika i proveru konačnih invarijanti. Cleanup tek kada su učesnici završili ili bezbedno zaustavljeni.

Kod poslednje slobodne jedinice, očekivanje nije samo da jedan poziv vrati grešku. Potrebno je potvrditi da postoji tačno jedna uspešna rezervacija, da je dostupnost 0 za svaki relevantan datum, da nema delimičnog booking-a i da transakcije nisu ostale otvorene. Ovo je plan dokaza za buduću Booking Engine fazu, ne tvrdnja da je takav test već implementiran.

---

# Mapa prenosa znanja na MiniStay

## G. Od izolovanog pravila do use case-a

`GuestCapacity` i `TokenExpiry` nisu „premali“ primeri. Oni su temelj za precizno definisanje ugovora. Ali u stvarnom use case-u imamo dodatne slojeve: validaciju, identitet korisnika, autorizaciju, čitanje podataka, transakciju, zaključavanje, izmene, eventualni izuzetak, odgovor i spoljne efekte. Svaki nivo testiranja daje drugačiji dokaz.

| MiniStay oblast | Unit — lokalno pravilo | Integration — stvarni proces | Functional / E2E — javni ugovor |
|---|---|---|---|
| Booking | Kapacitet, interval, cena | Inventory i booking atomicity, snapshot, last-unit race | Kreiranje, odbijanje, prikaz potvrde |
| Cancellation | Rok 48h, DST, status pravila | Promena statusa i vraćanje dostupnosti zajedno, double cancel | Autorizacija, odgovarajući odgovor, pregled rezervacije |
| Password reset | Hash, expiry, validacija lozinke | Single-use, password hash, auth_version i tokeni u jednoj transakciji | Generičan odgovor, novi login, odbijanje starog tokena |
| Inventory | Pravilo kapaciteta i intervala | Generisanje redova, zatvaranje datuma, promena kapaciteta, rollback | Dozvole vlasnika i javna dostupnost |
| Hotel/room catalog | Filter i validaciona pravila | SQL, constraints, mapiranje i arhiviranje | Objavljene sobe, filteri, vlasničke dozvole |

Tabela je mapa namere, ne gotov spisak test metoda. Precizan ugovor ćemo utvrditi u odgovarajućoj fazi MiniStay-a.

### Posebno važno za booking

MiniStay grupiše međusobno zamenljive jedinice istog tipa sobe. Preklapanje datuma dve rezervacije nije automatski bug. Bitno je da se ne prekorači kapacitet i da je inventory konzistentan za svaki datum u intervalu `[check_in, check_out)`. Checkout datum nije noćenje. Cene se čuvaju kao snapshot, a broj noći se izvodi iz intervala. MVP nema naplatu. Testovi moraju pratiti stvarni poslovni ugovor, a ne generički primer hotelske aplikacije.

## H. Redosled razmišljanja pre pisanja testa

Ovo je mali kontrolni postupak koji ćemo koristiti u narednim fazama. Ne moraš ga učiti napamet; cilj je da postane navika.

1. **Ugovor:** šta tačno operacija mora da uradi i šta nikada ne sme da uradi?
2. **Invarijante:** šta mora ostati tačno pre i posle uspeha ili neuspeha?
3. **Granica:** testiram izolovano pravilo, stvarni SQL, poslovni proces ili HTTP tok?
4. **Zavisnosti:** šta mora biti stvarno, a šta mogu kontrolisati (`FrozenClock`, mailer, token generator)?
5. **Transaction ownership:** ko radi BEGIN, COMMIT i ROLLBACK?
6. **Fixture:** da li je dovoljno necommitovano stanje ili drugi učesnik mora videti committed redove?
7. **Act:** koji poziv je predmet provere? Gde izazivam očekivanu grešku?
8. **Assert:** šta proveravam u povratnoj vrednosti, exception-u, bazi, observer-u i stanju transakcije?
9. **Cleanup:** kako uklanjam samo svoje podatke bez sakrivanja greške?
10. **Snaga testa:** da li bi test pao ako namerno pokvarim relevantan deo implementacije?

## I. Kada se vratimo na MiniStay

Dogovoreni redosled ostaje isti: završiti šest coding challenges pojedinačno, uraditi završnu evaluaciju modula, pa nastaviti MiniStay od **Phase 4.7 — PHPUnit Setup**. U Phase 4.7 fokus je bezbedna test konfiguracija i bootstrap; Phase 4.8 automatizuje odabrane foundation provere. Kompleksni booking/concurrency testovi dolaze u fazi Booking Engine-a, kada imamo odgovarajući SUT i poslovni ugovor.

Mentorski pristup za praktičan rad:

- Ti pišeš kod. Ne otkrivamo unapred naredne zadatke i ne preskačemo tvoje razmišljanje gotovim rešenjem.
- Kada zastaneš, prvi hint je pitanje o ugovoru ili invarijanti. Drugi hint je izbor nivoa testa i transaction ownership-a. Tek zatim konkretan smer za fixture, Act i Assert.
- Posebno podsećanje: **Lesson 10 = test-owned transaction; Lesson 11 = service-owned transaction u našim primerima.** Pre svakog relevantnog DB testa proveravamo koji obrazac odgovara stvarnom SUT-u.
- Kada vidiš grešku, prvo utvrđujemo da li je pogrešan produkcijski kod, test, fixture ili okruženje. Ne menjamo assertion samo da bismo dobili zeleno.
- Povezujemo male unit testove sa poslovnim procesom. Nije potrebno odmah samostalno osmisliti kompletnu test strategiju čitavog sistema; gradimo je po use case-ovima.

## J. Najvažnije za zapamtiti

**Repository test proverava pristup podacima. Service test proverava poslovni rezultat. Rollback fixture nije isto što i dokaz rollback-a poslovne transakcije. Observer nije concurrency test.**

Ako ti ove četiri rečenice postanu praktična navika, mnogo lakše ćeš povezati lekcije 5–11 sa MiniStay-om. Tvoja ocena 9.43/10 govori o teorijskom razumevanju u ovom checkpointu. Samostalno pisanje testova, složeniji failure scenariji, concurrency i CI/CD još zahtevaju praksu. To ćemo meriti odvojeno, kroz zadatke i rad na aplikaciji.

---

## Referentni materijal iz kursa

- `10. Database Integration Testing PDO and MySQL.md` — naročito odeljci 3–7: test konekcija, repository, rollback fixture, ograničenja obrasca.
- `11. Testing Services Transactions and Business Rules.md` — naročito odeljci 3–7: servisna transakcija, committed fixture, observer, failure i concurrency.
- `12. HTTP Authentication and Security Testing Fundamentals.md` — HTTP ugovor i sigurnosne granice.
- `14. Code Coverage Regression Testing and Testing Best Practices.md` — regression, coverage i završne provere.
- Dopunska lekcija 14.1 — Mutation Testing Fundamentals; `notes.md` — praktične nedoumice iz prethodnih lekcija.

**Status:** 15/15 interview pitanja završeno; šest coding challenges još nije započeto. Ovaj dokument ne menja zaključani plan modula niti predstavlja potvrdu da su budući MiniStay testovi, Infection ili CI/CD pipeline već implementirani.
