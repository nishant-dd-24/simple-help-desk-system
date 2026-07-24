# Seeded Data — Simple Help Desk Ticket System

This reflects the data produced by `seed_data.sql`: 3 admins, 10 agents, and 100 tickets.

Each seeded ticket also receives a status-log history that starts at `open`, follows valid transitions, and ends at the ticket's displayed status.

## Users

### Admins

| ID | Name | Email | Role | Status |
|---|---|---|---|---|
| 1 | Admin One | admin1@helpdesk.local | admin | active |
| 2 | Admin Two | admin2@helpdesk.local | admin | active |
| 3 | Admin Three | admin3@helpdesk.local | admin | active |

### Agents

| ID | Name | Email | Role | Status |
|---|---|---|---|---|
| 4 | Agent One | agent1@helpdesk.local | agent | active |
| 5 | Agent Two | agent2@helpdesk.local | agent | active |
| 6 | Agent Three | agent3@helpdesk.local | agent | active |
| 7 | Agent Four | agent4@helpdesk.local | agent | active |
| 8 | Agent Five | agent5@helpdesk.local | agent | active |
| 9 | Agent Six | agent6@helpdesk.local | agent | active |
| 10 | Agent Seven | agent7@helpdesk.local | agent | active |
| 11 | Agent Eight | agent8@helpdesk.local | agent | active |
| 12 | Agent Nine | agent9@helpdesk.local | agent | active |
| 13 | Agent Ten | agent10@helpdesk.local | agent | active |

All seeded accounts share the password `password`.

## Tickets

> `ticket_no` values below are one example output of `TCK-` + `HEX(RANDOM_BYTES(6))`. Since the SQL script generates this randomly, the actual values will differ each time it's run.

| Ticket No | Subject | Category | Priority | Status | Assigned To | Created By |
|---|---|---|---|---|---|---|
| TCK-CE2151BE6C6B | Software installation failing (#1) | Software Installation | medium | assigned | Agent Two | Admin Two |
| TCK-8C17F594A1A5 | Cannot connect to network (#2) | Network & WiFi | high | in_progress | Agent Three | Admin Three |
| TCK-78211AF5F066 | Password reset needed (#3) | Access & Credentials | urgent | resolved | Agent Four | Admin One |
| TCK-5CD8A88B8F27 | Email not syncing (#4) | Email Services | low | closed | Agent Five | Admin Two |
| TCK-063E3367525D | General support request (#5) | General Inquiry | medium | reopened | Agent Six | Admin Three |
| TCK-C95D2416A662 | Hardware not working (#6) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-FAFE8C717C7A | Software installation failing (#7) | Software Installation | urgent | assigned | Agent Eight | Admin Two |
| TCK-6EC35D7006A0 | Cannot connect to network (#8) | Network & WiFi | low | in_progress | Agent Nine | Admin Three |
| TCK-898BC058D680 | Password reset needed (#9) | Access & Credentials | medium | resolved | Agent Ten | Admin One |
| TCK-629ECD80253E | Email not syncing (#10) | Email Services | high | closed | Agent One | Admin Two |
| TCK-544CC30581D7 | General support request (#11) | General Inquiry | urgent | reopened | Agent Two | Admin Three |
| TCK-749FCD074AD8 | Hardware not working (#12) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-2430FCC57FB8 | Software installation failing (#13) | Software Installation | medium | assigned | Agent Four | Admin Two |
| TCK-B68C7E582C7C | Cannot connect to network (#14) | Network & WiFi | high | in_progress | Agent Five | Admin Three |
| TCK-F62C7BE3D191 | Password reset needed (#15) | Access & Credentials | urgent | resolved | Agent Six | Admin One |
| TCK-1B526354DFAE | Email not syncing (#16) | Email Services | low | closed | Agent Seven | Admin Two |
| TCK-044BFF19FA8F | General support request (#17) | General Inquiry | medium | reopened | Agent Eight | Admin Three |
| TCK-1DE3ED9CB636 | Hardware not working (#18) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-E069AA08F60B | Software installation failing (#19) | Software Installation | urgent | assigned | Agent Ten | Admin Two |
| TCK-20AAA7716E9E | Cannot connect to network (#20) | Network & WiFi | low | in_progress | Agent One | Admin Three |
| TCK-5920D5BA10E1 | Password reset needed (#21) | Access & Credentials | medium | resolved | Agent Two | Admin One |
| TCK-4104DCE2DC16 | Email not syncing (#22) | Email Services | high | closed | Agent Three | Admin Two |
| TCK-9DCC0CE90798 | General support request (#23) | General Inquiry | urgent | reopened | Agent Four | Admin Three |
| TCK-3E57A07E1A5F | Hardware not working (#24) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-8825B3EF3BAD | Software installation failing (#25) | Software Installation | medium | assigned | Agent Six | Admin Two |
| TCK-5B2A56AF942A | Cannot connect to network (#26) | Network & WiFi | high | in_progress | Agent Seven | Admin Three |
| TCK-60EAF0AF3D95 | Password reset needed (#27) | Access & Credentials | urgent | resolved | Agent Eight | Admin One |
| TCK-30F45E5ABE67 | Email not syncing (#28) | Email Services | low | closed | Agent Nine | Admin Two |
| TCK-25958560EB01 | General support request (#29) | General Inquiry | medium | reopened | Agent Ten | Admin Three |
| TCK-002F7DB088EC | Hardware not working (#30) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-A5A1F8C1F789 | Software installation failing (#31) | Software Installation | urgent | assigned | Agent Two | Admin Two |
| TCK-C677E5918AA9 | Cannot connect to network (#32) | Network & WiFi | low | in_progress | Agent Three | Admin Three |
| TCK-8B7B64D503EA | Password reset needed (#33) | Access & Credentials | medium | resolved | Agent Four | Admin One |
| TCK-B22C34BF3071 | Email not syncing (#34) | Email Services | high | closed | Agent Five | Admin Two |
| TCK-E503CAD92BD1 | General support request (#35) | General Inquiry | urgent | reopened | Agent Six | Admin Three |
| TCK-BA047469DEF2 | Hardware not working (#36) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-806F0089514C | Software installation failing (#37) | Software Installation | medium | assigned | Agent Eight | Admin Two |
| TCK-441078FB5D02 | Cannot connect to network (#38) | Network & WiFi | high | in_progress | Agent Nine | Admin Three |
| TCK-54CF32DD79E4 | Password reset needed (#39) | Access & Credentials | urgent | resolved | Agent Ten | Admin One |
| TCK-EE9B9B3DFA94 | Email not syncing (#40) | Email Services | low | closed | Agent One | Admin Two |
| TCK-1035CA81BF9B | General support request (#41) | General Inquiry | medium | reopened | Agent Two | Admin Three |
| TCK-EEF0141CDE79 | Hardware not working (#42) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-3DCE8969FD0F | Software installation failing (#43) | Software Installation | urgent | assigned | Agent Four | Admin Two |
| TCK-A56A70FECDA6 | Cannot connect to network (#44) | Network & WiFi | low | in_progress | Agent Five | Admin Three |
| TCK-90B0DCD47EA5 | Password reset needed (#45) | Access & Credentials | medium | resolved | Agent Six | Admin One |
| TCK-8C768F8C4471 | Email not syncing (#46) | Email Services | high | closed | Agent Seven | Admin Two |
| TCK-4089DEF6C9E0 | General support request (#47) | General Inquiry | urgent | reopened | Agent Eight | Admin Three |
| TCK-36B99E2B54B9 | Hardware not working (#48) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-766E4E4504E9 | Software installation failing (#49) | Software Installation | medium | assigned | Agent Ten | Admin Two |
| TCK-A8627541549B | Cannot connect to network (#50) | Network & WiFi | high | in_progress | Agent One | Admin Three |
| TCK-99B2E6355AEE | Password reset needed (#51) | Access & Credentials | urgent | resolved | Agent Two | Admin One |
| TCK-A32E60F6E7ED | Email not syncing (#52) | Email Services | low | closed | Agent Three | Admin Two |
| TCK-2FE50E78F2E1 | General support request (#53) | General Inquiry | medium | reopened | Agent Four | Admin Three |
| TCK-4DAF4B3CA7B4 | Hardware not working (#54) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-7228B0201F17 | Software installation failing (#55) | Software Installation | urgent | assigned | Agent Six | Admin Two |
| TCK-9C6001E82339 | Cannot connect to network (#56) | Network & WiFi | low | in_progress | Agent Seven | Admin Three |
| TCK-67288921C73F | Password reset needed (#57) | Access & Credentials | medium | resolved | Agent Eight | Admin One |
| TCK-A62C68E491FF | Email not syncing (#58) | Email Services | high | closed | Agent Nine | Admin Two |
| TCK-23217C7E6EB3 | General support request (#59) | General Inquiry | urgent | reopened | Agent Ten | Admin Three |
| TCK-672FD1412CEA | Hardware not working (#60) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-8BF29530EEA3 | Software installation failing (#61) | Software Installation | medium | assigned | Agent Two | Admin Two |
| TCK-05449BAC4B7D | Cannot connect to network (#62) | Network & WiFi | high | in_progress | Agent Three | Admin Three |
| TCK-851446102184 | Password reset needed (#63) | Access & Credentials | urgent | resolved | Agent Four | Admin One |
| TCK-1F042E16CE2C | Email not syncing (#64) | Email Services | low | closed | Agent Five | Admin Two |
| TCK-C022B0CD6472 | General support request (#65) | General Inquiry | medium | reopened | Agent Six | Admin Three |
| TCK-FA9A3BEA4F05 | Hardware not working (#66) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-0C8EDC2321A0 | Software installation failing (#67) | Software Installation | urgent | assigned | Agent Eight | Admin Two |
| TCK-55FB2D021809 | Cannot connect to network (#68) | Network & WiFi | low | in_progress | Agent Nine | Admin Three |
| TCK-3922005A9EA6 | Password reset needed (#69) | Access & Credentials | medium | resolved | Agent Ten | Admin One |
| TCK-DBB7296F28B7 | Email not syncing (#70) | Email Services | high | closed | Agent One | Admin Two |
| TCK-985DDF247FFE | General support request (#71) | General Inquiry | urgent | reopened | Agent Two | Admin Three |
| TCK-83AA35B560C4 | Hardware not working (#72) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-E787C7CE4A5D | Software installation failing (#73) | Software Installation | medium | assigned | Agent Four | Admin Two |
| TCK-7136F9B70981 | Cannot connect to network (#74) | Network & WiFi | high | in_progress | Agent Five | Admin Three |
| TCK-22FBB6E024BD | Password reset needed (#75) | Access & Credentials | urgent | resolved | Agent Six | Admin One |
| TCK-ED88E45647B4 | Email not syncing (#76) | Email Services | low | closed | Agent Seven | Admin Two |
| TCK-7D37F3353519 | General support request (#77) | General Inquiry | medium | reopened | Agent Eight | Admin Three |
| TCK-C76EFBD69A4F | Hardware not working (#78) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-BACCDC253A88 | Software installation failing (#79) | Software Installation | urgent | assigned | Agent Ten | Admin Two |
| TCK-1C21D1989F57 | Cannot connect to network (#80) | Network & WiFi | low | in_progress | Agent One | Admin Three |
| TCK-08487AED1168 | Password reset needed (#81) | Access & Credentials | medium | resolved | Agent Two | Admin One |
| TCK-B02272E62F05 | Email not syncing (#82) | Email Services | high | closed | Agent Three | Admin Two |
| TCK-0F54AF09E362 | General support request (#83) | General Inquiry | urgent | reopened | Agent Four | Admin Three |
| TCK-7525487872A5 | Hardware not working (#84) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-B757EAF3036A | Software installation failing (#85) | Software Installation | medium | assigned | Agent Six | Admin Two |
| TCK-14C9927483D6 | Cannot connect to network (#86) | Network & WiFi | high | in_progress | Agent Seven | Admin Three |
| TCK-5FFDDD798D45 | Password reset needed (#87) | Access & Credentials | urgent | resolved | Agent Eight | Admin One |
| TCK-FB5F202B9D89 | Email not syncing (#88) | Email Services | low | closed | Agent Nine | Admin Two |
| TCK-DD7626C9585E | General support request (#89) | General Inquiry | medium | reopened | Agent Ten | Admin Three |
| TCK-AA641A6FD344 | Hardware not working (#90) | Hardware Support | high | open | Unassigned | Admin One |
| TCK-1FAF47E5CA18 | Software installation failing (#91) | Software Installation | urgent | assigned | Agent Two | Admin Two |
| TCK-0621BA16AEDA | Cannot connect to network (#92) | Network & WiFi | low | in_progress | Agent Three | Admin Three |
| TCK-FE963AA856F5 | Password reset needed (#93) | Access & Credentials | medium | resolved | Agent Four | Admin One |
| TCK-A388ED9A008A | Email not syncing (#94) | Email Services | high | closed | Agent Five | Admin Two |
| TCK-5E57C9A17864 | General support request (#95) | General Inquiry | urgent | reopened | Agent Six | Admin Three |
| TCK-8DC3BF02CFF4 | Hardware not working (#96) | Hardware Support | low | open | Unassigned | Admin One |
| TCK-B520C145B6BD | Software installation failing (#97) | Software Installation | medium | assigned | Agent Eight | Admin Two |
| TCK-B039591DF7B8 | Cannot connect to network (#98) | Network & WiFi | high | in_progress | Agent Nine | Admin Three |
| TCK-24DE52882B57 | Password reset needed (#99) | Access & Credentials | urgent | resolved | Agent Ten | Admin One |
| TCK-6CF7FC1FEF61 | Email not syncing (#100) | Email Services | low | closed | Agent One | Admin Two |
