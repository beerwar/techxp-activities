Week 14 Lesson 1 - Task 3: Build the Same Chart Twice Challenge

Canvas faults

| Change | What happened in Edge |
|---|---|
| Removed the triangle's `beginPath()` | The gold circle turned green when the triangle was filled. Both shapes were still in the same path. Restoring the line kept the circle gold. |
| Removed the canvas width and height attributes and set the size to 280 by 220 in CSS | The drawing surface fell back to 300 by 150. The circle appeared as a tall oval, about 30 px wide and 47 px high. Restoring the attributes made it round again. |

Recommendation

I would use SVG for a dashboard with twelve bars. Each bar can change colour on hover and report its value when clicked. With only twelve bars, keeping a separate element for each one is manageable. I would use Canvas for a live visualiser with ten thousand points. It can redraw the points on one surface each frame, and I would only need individual elements if users had to interact with each point.
