
document.addEventListener("DOMContentLoaded", () => {
  // Matter.js setup with improved rendering options
  const Engine = Matter.Engine,
    Render = Matter.Render,
    Runner = Matter.Runner,
    Bodies = Matter.Bodies,
    Composite = Matter.Composite,
    Mouse = Matter.Mouse,
    MouseConstraint = Matter.MouseConstraint;

  const container = document.querySelector(".social-images-container");
  const engine = Engine.create({
    enableSleeping: true, // Enable sleeping for better performance
  });

  const render = Render.create({
    element: container,
    engine: engine,
    options: {
      width: container.clientWidth,
      height: container.clientHeight,
      wireframes: false,
      background: "transparent",
      backgroundImage: "assets/images/png/bg-social-platforms.png",
      backgroundSize: "cover",
      backgroundPosition: "center",
      pixelRatio: window.devicePixelRatio,
      showSleeping: false,
      showDebug: false,
      showBounds: false,
      showVelocity: false,
      showCollisions: false,
      showSeparations: false,
      showAxes: false,
      showPositions: false,
      showAngleIndicator: false,
      showIds: false,
    },
  });

  // Create bodies with improved physics properties
  const socialImages = document.querySelectorAll(".social-image");
  const bodies = [];

  socialImages.forEach((img, index) => {
    // const x = 150 + index * 200; // Increased spacing between images
    // const y = 150 + Math.random() * 100;
    let x, y;

    if (index === 0) {
      // Position the first icon at the left bottom
      x = 50;
      y = container.clientHeight - 50;
    } else {
      // Position remaining icons on the right side
      x = container.clientWidth - 110 + index * 10;
      y = 150 + Math.random() * 50;
    }

    const body = Bodies.rectangle(x, y, 100, 100, {
      chamfer: { radius: 5 },
      restitution: 0.2,
      friction: 0.8,
      frictionAir: 0.005, // Increased air friction to reduce overlapping
      density: 0.002, // Increased density for more stable movement
      sleepThreshold: 60,
      collisionFilter: {
        group: 1, // Add collision group
        category: 0x0001,
        mask: 0x0001,
      },
      render: {
        sprite: {
          texture: img.src,
          xScale: 0.3,
          yScale: 0.3,
        },
      },
    });

    // Add collision event handling
    body.onCollide = function (pair) {
      const otherBody = pair.bodyA === this ? pair.bodyB : pair.bodyA;
      const force = 0.005;
      const angle = Math.atan2(
        this.position.y - otherBody.position.y,
        this.position.x - otherBody.position.x
      );
      Matter.Body.applyForce(this, this.position, {
        x: Math.cos(angle) * force,
        y: Math.sin(angle) * force,
      });
    };

    bodies.push(body);
    img.remove();
  });

  Composite.add(engine.world, bodies);

  // Add collision detection
  Matter.Events.on(engine, "collisionStart", function (event) {
    event.pairs.forEach((pair) => {
      if (pair.bodyA.onCollide) pair.bodyA.onCollide(pair);
      if (pair.bodyB.onCollide) pair.bodyB.onCollide(pair);
    });
  });

  // Improved mouse constraint
  const mouse = Mouse.create(render.canvas);
  const mouseConstraint = MouseConstraint.create(engine, {
    mouse: mouse,
    constraint: {
      stiffness: 0.2,
      render: {
        visible: false,
      },
    },
  });

  // Mouse interaction events
  Matter.Events.on(mouseConstraint, "mousedown", function (event) {
    const mousePosition = event.mouse.position;
    const body = event.source.body;

    if (body) {
      Matter.Sleeping.set(body, false);
      render.canvas.style.cursor = "grabbing";
    }
  });

  Matter.Events.on(mouseConstraint, "mouseup", function () {
    render.canvas.style.cursor = "grab";
  });

  Matter.Events.on(mouseConstraint, "mousemove", function (event) {
    const body = event.source.body;
    if (body) {
      Matter.Sleeping.set(body, false);
    }
  });

    // Add wheel event listener to allow scrolling
    render.canvas.addEventListener('wheel', function(event) {
      // Allow the default scroll behavior
      event.stopPropagation();
    }, { passive: true });
  
    // Add touch event listeners to allow touch scrolling
    render.canvas.addEventListener('touchstart', function(event) {
      // Allow touch events to propagate for scrolling
      event.stopPropagation();
    }, { passive: true });
  
    render.canvas.addEventListener('touchmove', function(event) {
      // Allow touch events to propagate for scrolling
      event.stopPropagation();
    }, { passive: true });

  // Add boundaries with some padding
  const padding = 5;
  const walls = [
    Bodies.rectangle(
      render.canvas.width / 2,
      -padding / 2,
      render.canvas.width,
      padding,
      { isStatic: true }
    ),
    Bodies.rectangle(
      render.canvas.width / 2,
      render.canvas.height + padding / 2,
      render.canvas.width,
      padding,
      { isStatic: true }
    ),
    Bodies.rectangle(
      -padding / 2,
      render.canvas.height / 2,
      padding,
      render.canvas.height,
      { isStatic: true }
    ),
    Bodies.rectangle(
      render.canvas.width + padding / 2,
      render.canvas.height / 2,
      padding,
      render.canvas.height,
      { isStatic: true }
    ),
  ];

  Composite.add(engine.world, walls);
  Composite.add(engine.world, mouseConstraint);

  // Set gravity to zero for horizontal movement
  engine.world.gravity.y = 0;
  engine.world.gravity.scale = 0.001;

  // Keep the canvas responsive
  window.addEventListener("resize", () => {
    render.canvas.width = container.clientWidth;
    render.canvas.height = container.clientHeight;
    Matter.Render.setPixelRatio(render, window.devicePixelRatio);
  });

  render.mouse = mouse;
  Runner.run(engine);
  Render.run(render);
});