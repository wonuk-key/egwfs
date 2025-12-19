    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script>
      // result-list 아이템 순차 노출 애니메이션
      gsap.from(".result-list__item", {
        opacity: 0,
        y: -80,
        duration: 0.5,
        stagger: 0.1,
        ease: "power2.out",
      });
    </script>