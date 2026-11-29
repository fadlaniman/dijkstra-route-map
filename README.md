## Preview
<img width="1920" height="1080" alt="Screenshot (5)" src="https://github.com/user-attachments/assets/f703010a-25fd-494a-a004-1e67c8a0baa2" />

## Dataset
<table>
<tr>
<td valign="top" width="48%">

#### Nodes
| ID  | Name | Latitude | Longitude |
|:---:|:-----|---------:|----------:|
| 1   | T1   | 2.269**  | 97.817**  |
| 2   | T2   | 2.270**  | 97.812**  |
| 3   | T3   | 2.273**  | 97.814**  |
| 4   | T4   | 2.273**  | 97.812**  |
| ... | ...  | ...      | ...       |
| 46  | T46  | 2.268**  | 97.812**  |
| 47  | T47  | 2.297**  | 97.406**  |
| 48  | T48  | 2.298**  | 97.408**  |
| 49  | T49  | 2.299**  | 97.407**  |

</td>
<td width="4%"></td>
<td valign="top" width="48%">

#### Graphs (Edges)
| ID  | Start Node | End Node | Distance (m) |
|:---:|:----------:|:--------:|-------------:|
| 1   | T1         | T2       | 628.49       |
| 2   | T1         | T3       | 527.4        |
| 3   | T3         | T4       | 170.91       |
| 4   | T2         | T4       | 267.61       |
| ... | ...        | ...      | ...          |
| 16  | T12        | T15      | 951.08       |
| 17  | T13        | T14      | 782.45       |
| 18  | T14        | T15      | 143.62       |
| 19  | T14        | T16      | 174.42       |

</td>
</tr>
</table>

## Method
***Dijkstra*** is an algorithm for finding the shortest paths between nodes in a weighted graph, such as a road network. It was conceived by the computer scientist Edsger W. Dijkstra in 1956 and published in 1959. Given a source node, the algorithm computes the shortest distance from that node to every other node, and the result can be represented as a *shortest-path tree*. It can also be stopped early once a specific destination node has been reached. The algorithm requires all edge weights to be non-negative.

***How it works***
1. Assign a tentative distance of 0 to the start node and infinity to all other nodes. Mark all nodes as unvisited.
2. From the unvisited nodes, select the one with the smallest tentative distance as the current node.
3. For each unvisited neighbor of the current node, calculate the distance through the current node. If it is smaller than the neighbor's stored distance, update it and record the current node as its predecessor.
4. Mark the current node as visited. A visited node will not be checked again.
5. Stop when the destination node is visited, or when the smallest tentative distance among unvisited nodes is infinity (no path exists). Otherwise, return to step 2.
6. Trace the predecessors back from the destination to the start node to obtain the shortest route.

*Source: [Wikipedia](https://en.wikipedia.org/wiki/Dijkstra%27s_algorithm)*

## Result
**Start node:** T1 | **Destination node:** T9
| Item | Value |
|:-----|:------|
| Shortest route | T1 → T3 → T6 → T9 |
| Total distance | 1397.47 m |

#### Distance Breakdown
| Edges | Distance (m) |
|:--------|-------------:|
| T1 → T3 | 527.4 |
| T3 → T6 | 336.15 |
| T6 → T9 | 533.92 |
| **Total** | **1397.47** |

The route is obtained by tracing predecessors back from T9: T9 ← T6 ← T3 ← T1.

## Tools
<p align="left">
  <a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"></a>
  <a href="https://www.mysql.com"><img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"></a>
  <a href="https://leafletjs.com"><img src="https://img.shields.io/badge/Leaflet-199900?style=for-the-badge&logo=leaflet&logoColor=white" alt="Leaflet"></a>
  <a href="https://getbootstrap.com"><img src="https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap"</a>
  <a href="https://www.apachefriends.org"><img src="https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white" alt="XAMPP"></a>
</p>

## Installation
#### 1. Clone Repository
```bash
git clone https://github.com/fadlaniman/dijkstra-route-map.git
cd dijkstra-route-map
```

#### 2. Import Database
```bash
mysql -u root -p dijkstra < database.sql
```
#### 3. Running Application
```bash
php artisan serve
```
#### 4. Access the Application
```bash
Open your browser and go to `http://127.0.0.1:8000`.
```
